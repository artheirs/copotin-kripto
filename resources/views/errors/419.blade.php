@extends('errors.layout')
@section('code', '419')
@section('title', 'Sesi formulir kedaluwarsa.')
@section('message', $exception?->getMessage() && ! in_array(419, [404, 419, 500, 503]) && ! str_starts_with($exception->getMessage(), 'No query') ? $exception->getMessage() : 'Halaman terbuka terlalu lama. Muat ulang halaman, lalu kirim formulir sekali lagi.')
