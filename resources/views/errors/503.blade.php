@extends('errors.layout')
@section('code', '503')
@section('title', 'Sedang dalam pemeliharaan.')
@section('message', $exception?->getMessage() && ! in_array(503, [404, 419, 500, 503]) && ! str_starts_with($exception->getMessage(), 'No query') ? $exception->getMessage() : 'Silakan buka kembali beberapa menit lagi.')
