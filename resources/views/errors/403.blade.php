@extends('errors.layout')
@section('code', '403')
@section('title', __('You do not have access'))
@php($said = isset($exception) ? trim($exception->getMessage()) : '')
@section('message', ($said !== '' && ! in_array($said, ['This action is unauthorized.', 'Forbidden'], true) && ! str_contains($said, 'signature')) ? $said : __('Your role cannot do this. Ask an admin if you think it should.'))
@auth
    @php($roleName = rescue(fn () => auth()->user()->roleIn(), null, false))
    @if ($roleName)
        @section('extra', __('You are signed in as :role. Owners and admins can change roles under Team.', ['role' => __(ucfirst($roleName))]))
    @endif
@endauth
