@extends('errors.layout')
@section('code', '403')
@section('title', 'Halaman ini tidak tersedia untuk akun Anda.')
@section('message', $exception?->getMessage() && ! in_array(403, [404, 419, 500, 503]) && ! str_starts_with($exception->getMessage(), 'No query') ? $exception->getMessage() : 'Akun Anda tidak memiliki akses ke halaman ini.')
