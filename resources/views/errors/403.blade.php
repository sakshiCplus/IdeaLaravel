@props([
    'code'=> 403,
    'msg' => __($exception->getMessage() ?: 'Forbidden'),
    'title' =>" 403  | " . __($exception->getMessage() ?: 'Forbidden'),
])
@extends('errors::minimal')
