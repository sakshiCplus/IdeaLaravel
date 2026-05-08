@props([
    'code'=> 429,
    'msg' => __('Too Many Requests'),
    'title' =>" 429  | " .  __('Too Many Requests'),
])
@extends('errors::minimal')
