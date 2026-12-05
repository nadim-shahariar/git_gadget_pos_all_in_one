<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $page->title }}</title>
<style>body{font-family:-apple-system,Segoe UI,Roboto,sans-serif;max-width:760px;margin:40px auto;padding:0 20px;line-height:1.7;color:#1f2937}h1{font-size:28px;margin-bottom:18px}a{color:#2563eb}</style>
</head><body>
<h1>{{ $page->title }}</h1>
<div>{!! nl2br(e($page->body)) !!}</div>
</body></html>
