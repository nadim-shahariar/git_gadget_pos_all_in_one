<?php

namespace Modules\AiAssistance\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Http;
use Modules\AiAssistance\Entities\AiDraft;

class AiController extends Controller
{
    protected function businessId()
    {
        return (int) request()->session()->get('user.business_id');
    }

    public function index()
    {
        $drafts = AiDraft::where('business_id', $this->businessId())->orderByDesc('id')->limit(20)->get();

        return view('aiassistance::index', [
            'drafts' => $drafts,
            'configured' => ! empty(config('ai.key')),
        ]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'kind' => 'required|in:product_description,report_summary,marketing_sms',
            'prompt' => 'required|max:2000',
        ]);

        $key = config('ai.key');

        if (empty($key)) {
            return back()->with('status', [
                'success' => 0,
                'msg' => 'Add OPENAI_API_KEY to .env to enable AI drafts.',
            ])->withInput();
        }

        $instructions = [
            'product_description' => 'Write a concise product description for a POS catalogue. Two short paragraphs, no markdown.',
            'report_summary' => 'Summarise the following business numbers in plain language for a shop owner. Bullet points, no markdown.',
            'marketing_sms' => 'Write one short promotional SMS under 160 characters.',
        ][$request->kind];

        try {
            $response = Http::withToken($key)
                ->timeout(45)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => config('ai.model'),
                    'messages' => [
                        ['role' => 'system', 'content' => $instructions],
                        ['role' => 'user', 'content' => $request->prompt],
                    ],
                    'max_tokens' => 500,
                ]);

            if (! $response->successful()) {
                $message = $response->json('error.message') ?: 'OpenAI returned '.$response->status();

                return back()->with('status', ['success' => 0, 'msg' => $message])->withInput();
            }

            $output = trim((string) $response->json('choices.0.message.content'));
        } catch (\Throwable $e) {
            return back()->with('status', ['success' => 0, 'msg' => 'AI request failed: '.$e->getMessage()])->withInput();
        }

        AiDraft::create([
            'business_id' => $this->businessId(),
            'kind' => $request->kind,
            'prompt' => $request->prompt,
            'output' => $output,
            'created_by' => optional(auth()->user())->id,
        ]);

        return back()->with('status', ['success' => 1, 'msg' => 'Draft generated.']);
    }

    public function destroy($id)
    {
        AiDraft::where('business_id', $this->businessId())->where('id', $id)->delete();

        return back()->with('status', ['success' => 1, 'msg' => 'Draft removed.']);
    }
}
