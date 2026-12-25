@extends('errors.layout')
@section('code', '409')
@section('title', 'Langkah ini sudah tidak bisa dilakukan.')
@section('message', $exception?->getMessage() && ! in_array(409, [404, 419, 500, 503]) && ! str_starts_with($exception->getMessage(), 'No query') ? $exception->getMessage() : 'Status berubah sejak halaman dibuka. Muat ulang halaman untuk melihat status terbaru.')
