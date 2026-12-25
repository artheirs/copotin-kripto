@extends('errors.layout')
@section('code', '404')
@section('title', 'Halaman atau barang tidak ditemukan.')
@section('message', $exception?->getMessage() && ! in_array(404, [404, 419, 500, 503]) && ! str_starts_with($exception->getMessage(), 'No query') ? $exception->getMessage() : 'Barang mungkin sudah terjual atau ditarik oleh penjual, atau alamat halaman salah ketik.')
