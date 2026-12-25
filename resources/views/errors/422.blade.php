@extends('errors.layout')
@section('code', '422')
@section('title', 'Permintaan tidak bisa diproses.')
@section('message', $exception?->getMessage() && ! in_array(422, [404, 419, 500, 503]) && ! str_starts_with($exception->getMessage(), 'No query') ? $exception->getMessage() : 'Batas waktunya mungkin sudah lewat atau jawabannya sudah pernah dikirim. Muat ulang halaman untuk melihat status terbaru.')
