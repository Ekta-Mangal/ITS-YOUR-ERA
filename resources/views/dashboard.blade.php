@extends('include.master')

@section('content')
    <style>
        .dash-section-title {
            font-weight: 700;
            font-size: 18px;
            margin: 0 0 12px 0;
            color: #334155;
        }
        .dash-section {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 16px;
            background: #ffffff;
            box-shadow: 0 6px 14px rgba(0,0,0,0.04);
        }
        .dash-card {
            background: linear-gradient(135deg, #f8fafc 0%, #eef2f7 100%);
            border-radius: 12px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.06);
            border: 1px solid #e2e8f0;
            height: 120px;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .dash-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(0,0,0,0.08);
            border-color: #cbd5e1;
        }
        .dash-card .label {
            font-size: 14px;
            color: #64748b;
            font-weight: 600;
        }
        .dash-card .value {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            margin-top: 6px;
        }
        .dash-card .icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
        }
        .bg-gradient-blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .bg-gradient-green { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-gradient-slate { background: linear-gradient(135deg, #94a3b8, #475569); }
        .bg-gradient-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-gradient-teal { background: linear-gradient(135deg, #14b8a6, #0d9488); }
        .bg-gradient-emerald { background: linear-gradient(135deg, #34d399, #10b981); }
        .mb-18 { margin-bottom: 18px; }
    </style>
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-default">
                            <div class="card-header">
                                <h3 class="card-title mt-2 font-weight-bold">Dashboard</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <!-- Tenants -->
                                            <div class="col-lg-4 mb-3">
                                                <div class="dash-section h-100">
                                                    <div class="dash-section-title">Tenants</div>
                                                    <div class="dash-card mb-0">
                                                        <div>
                                                            <div class="label">Active Tenants</div>
                                                            <div class="value">
                                                                {{ $activeTenants ?? 0 }} / {{ $totalTenants ?? 0 }}
                                                            </div>
                                                        </div>
                                                        <div class="icon bg-gradient-blue">
                                                            <i class="fas fa-users"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Landlords -->
                                            <div class="col-lg-4 mb-3">
                                                <div class="dash-section h-100">
                                                    <div class="dash-section-title">Landlords</div>
                                                    <div class="dash-card mb-0">
                                                        <div>
                                                            <div class="label">Active Landlords</div>
                                                            <div class="value">
                                                                {{ $activeLandlords ?? 0 }} / {{ $totalLandlords ?? 0 }}
                                                            </div>
                                                        </div>
                                                        <div class="icon bg-gradient-emerald">
                                                            <i class="fas fa-user-tie"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Properties -->
                                            <div class="col-lg-4 mb-3">
                                                <div class="dash-section h-100">
                                                    <div class="dash-section-title">Properties</div>
                                                    <div class="dash-card mb-0">
                                                        <div>
                                                            <div class="label">Properties Rented</div>
                                                            <div class="value">
                                                                {{ $rentedProperties ?? 0 }} / {{ $totalProperties ?? 0 }}
                                                            </div>
                                                        </div>
                                                        <div class="icon bg-gradient-teal">
                                                            <i class="fas fa-building"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h3 class="card-title"><strong>Attachments expiring in next {{ $expiringWindowDays ?? 30 }} days</strong></h3>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped mb-0">
                                                                <thead>
                                                                    <tr>
                                                                        <th><strong>Title</strong></th>
                                                                        <th><strong>Type</strong></th>
                                                                        <th><strong>Related</strong></th>
                                                                        <th><strong>Expires On</strong></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse(($attachmentsExpiring ?? []) as $att)
                                                                        <tr>
                                                                            <td>{{ $att->title }}</td>
                                                                            <td class="text-capitalize">{{ $att->type->name }}</td>
                                                                            <td>
                                                                                @php($related = $att->related())
                                                                                @if($related)
                                                                                    @if($att->type === \App\Enums\AttachmentType::Tenant || $att->type === \App\Enums\AttachmentType::Landlord)
                                                                                        {{ ($related->first_name ?? '') . ' ' . ($related->last_name ?? '') }}
                                                                                    @elseif($att->type === \App\Enums\AttachmentType::Property)
                                                                                        {{ $related->title ?? ('Property #' . $att->related_id) }}
                                                                                    @else
                                                                                        {{ $att->related_id }}
                                                                                    @endif
                                                                                @else
                                                                                    {{ $att->related_id }}
                                                                                @endif
                                                                            </td>
                                                                            <td>{{ \Carbon\Carbon::parse($att->expiration_date)->format('Y-m-d') }}</td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr>
                                                                            <td colspan="4" class="text-center text-muted">No attachments expiring soon</td>
                                                                        </tr>
                                                                    @endforelse
                                                                </tbody>

                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h3 class="card-title"><strong>Leases expiring in next {{ $expiringWindowDays ?? 30 }} days</strong></h3>
                                                    </div>
                                                    <div class="card-body p-0">
                                                        <div class="table-responsive">
                                                            <table class="table table-striped mb-0">
                                                                <thead>
                                                                    <tr>
                                                                        <th><strong>Lease ID</strong></th>
                                                                        <th><strong>Tenant</strong></th>
                                                                        <th><strong>Property</strong></th>
                                                                        <th><strong>Ends On</strong></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse(($leasesExpiring ?? []) as $lease)
                                                                        <tr>
                                                                            <td>{{ $lease->id }}</td>
                                                                            <td>{{ optional($lease->tenant)->first_name }} {{ optional($lease->tenant)->last_name }}</td>
                                                                            <td>{{ optional($lease->property)->title ?? ('Property #' . $lease->property_id) }}</td>
                                                                            <td>{{ \Carbon\Carbon::parse($lease->lease_end)->format('Y-m-d') }}</td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr>
                                                                            <td colspan="4" class="text-center text-muted">No leases expiring soon</td>
                                                                        </tr>
                                                                    @endforelse
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
