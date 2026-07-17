@extends('layouts.app')

@section('title','Dashboard')

@push('head')
<link rel="stylesheet" href="/admin/voyager-assets?path=css/app.css">
<style>
  body {
    background: radial-gradient(circle at 20% 20%, #1b2a3d 0%, #0d1624 55%, #0a1220 100%) !important;
    color: #e7edf5;
  }

  .navbar {
    background: rgba(12, 20, 32, 0.92) !important;
    border-bottom: 1px solid rgba(142, 166, 196, 0.2);
  }

  .navbar .nav-link {
    color: #c5d3e5 !important;
  }

  .navbar .nav-link:hover {
    color: #ffffff !important;
  }

  .vdash-header {
    border-bottom: 1px solid rgba(142, 166, 196, 0.25);
    margin-bottom: 22px;
    padding-bottom: 14px;
  }

  .vdash-title {
    font-size: 30px;
    margin: 0;
    color: #e7edf5;
    font-weight: 700;
  }

  .vdash-subtitle {
    color: #9fb1c7;
    margin-top: 6px;
    margin-bottom: 0;
  }

  .vdash-widget {
    border-radius: 8px;
    border: 0;
    box-shadow: 0 6px 20px rgba(34, 167, 240, 0.08);
    overflow: hidden;
  }

  .vdash-widget .card-body {
    padding: 18px;
  }

  .vdash-widget-title {
    color: #ffffff;
    opacity: 0.92;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin: 0;
  }

  .vdash-widget-value {
    color: #ffffff;
    font-size: 28px;
    margin: 6px 0 0;
    font-weight: 700;
  }

  .vdash-main-card {
    border: 1px solid rgba(142, 166, 196, 0.22);
    border-radius: 10px;
    box-shadow: 0 10px 26px rgba(0, 0, 0, 0.3);
    background: linear-gradient(160deg, rgba(27, 39, 56, 0.95) 0%, rgba(18, 27, 41, 0.96) 100%);
    color: #e7edf5;
  }

  .vdash-main-card h5 {
    color: #eef4fb;
  }

  .muted {
    color: #9fb1c7 !important;
  }
</style>
@endpush

@section('content')
<div class="row vdash-header">
  <div class="col-md-8">
    <h1 class="vdash-title">Dashboard</h1>
    <p class="vdash-subtitle">Painel para acompanhar sua operação imobiliária.</p>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card vdash-widget" style="background: linear-gradient(135deg, #22A7F0 0%, #1992db 100%);">
      <div class="card-body">
        <p class="vdash-widget-title">Imóveis Ativos</p>
        <p class="vdash-widget-value">128</p>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card vdash-widget" style="background: linear-gradient(135deg, #26a65b 0%, #1f954f 100%);">
      <div class="card-body">
        <p class="vdash-widget-title">Leads do Mês</p>
        <p class="vdash-widget-value">42</p>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card vdash-widget" style="background: linear-gradient(135deg, #f39c12 0%, #de8b0d 100%);">
      <div class="card-body">
        <p class="vdash-widget-title">Vistorias Agendadas</p>
        <p class="vdash-widget-value">17</p>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card vdash-main-card p-4">
      <h5 class="mb-2">Bem-vindo</h5>
      <p class="muted mb-0"></p>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
// Simple route guard: redirect to login if no token
if(!localStorage.getItem('api_token')){ window.location.href = '/login'; }
</script>
@endpush
