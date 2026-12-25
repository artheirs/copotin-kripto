@extends('errors.layout')
@section('code', '429')
@section('title', 'Terlalu banyak percobaan.')
@section('message', $exception?->getMessage() && ! in_array(429, [404, 419, 500, 503]) && ! str_starts_with($exception->getMessage(), 'No query') ? $exception->getMessage() : 'Tunggu sekitar satu menit, lalu coba lagi.')
