@extends('errors.layout')
@section('code', '500')
@section('title', 'Terjadi kendala pada halaman ini.')
@section('message', $exception?->getMessage() && ! in_array(500, [404, 419, 500, 503]) && ! str_starts_with($exception->getMessage(), 'No query') ? $exception->getMessage() : 'Mohon coba lagi beberapa saat lagi.')
