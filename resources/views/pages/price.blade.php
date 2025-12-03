@extends('layouts.pagenavbar')

@section('css')
    <link rel="stylesheet" href="css/price.css">
    <style>
        .pricing-wrapper .card {
            border: none;
            border-radius: 18px;
            color: #0f172a;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }

        .pricing-wrapper .card.college {
            background: linear-gradient(135deg, #eef2ff, #c7d2fe);
        }

        .pricing-wrapper .card.employee {
            background: linear-gradient(135deg, #ecfeff, #bae6fd);
        }

        .pricing-wrapper .card.transform {
            background: linear-gradient(135deg, #fef9c3, #fde68a);
        }

        .pricing-wrapper .card .btn-choose {
            margin-top: 0.5rem;
            background-color: #0f172a;
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 10px 24px;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .pricing-wrapper .card .btn-choose:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2);
        }

        .pricing-wrapper .plan-status {
            min-height: 28px;
            margin-top: 12px;
            font-weight: 600;
            border-radius: 8px;
            padding: 6px 12px;
            transition: opacity 0.2s ease;
        }

        .pricing-wrapper .plan-status.is-success {
            background-color: #dcfce7;
            color: #166534;
        }

        .pricing-wrapper .plan-status.is-error {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-price {
            background-color: #eef2ff;
            color: #1d4ed8;
        }
    </style>
@endsection

@section('script')
    <script>
        const csrfToken = '{{ csrf_token() }}';
        document.addEventListener('DOMContentLoaded', function() {
            const chooseButtons = document.querySelectorAll('.btn-choose');
            chooseButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const planId = this.dataset.planId;
                    const statusElement = document.querySelector(`.plan-status[data-plan-status="${planId}"]`);
                    button.disabled = true;

                    fetch(`/price/${planId}/choose`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                        .then(async response => {
                            const data = await response.json().catch(() => ({}));
                            if (!response.ok) {
                                if (response.status === 401) {
                                    window.location.href = '{{ route('login') }}';
                                    return;
                                }
                                throw new Error(data.message || 'Unable to select plan');
                            }
                            showPlanStatus(statusElement, data.message || 'Plan selected successfully.', true);
                        })
                        .catch(error => {
                            showPlanStatus(statusElement, error.message, false);
                        })
                        .finally(() => {
                            button.disabled = false;
                        });
                });
            });
        });

        function showPlanStatus(element, message, success) {
            if (!element) return;
            element.textContent = message;
            element.classList.remove('text-muted', 'is-success', 'is-error');
            element.classList.add(success ? 'is-success' : 'is-error');

            clearTimeout(element.dataset.timeoutId);
            const timeoutId = setTimeout(() => {
                element.textContent = '';
                element.classList.remove('is-success', 'is-error');
                element.classList.add('text-muted');
            }, 5000);
            element.dataset.timeoutId = timeoutId;
        }
    </script>
@endsection

@section('content')
   <div class="hero-section">
        <h1 class="hero-title">Our <span>Pricing</span></h1>
        
        <div class="dots-decoration dots-left"></div>
        <div class="dots-decoration dots-right"></div>
    </div>

    <div class="pricing-wrapper">
        @php
            $styles = [
                ['card' => 'college', 'icon_one' => 'fa-building-columns', 'icon_two' => 'fa-regular fa-calendar-days'],
                ['card' => 'employee', 'icon_one' => 'fa-user-check', 'icon_two' => 'fa-regular fa-calendar-check'],
                ['card' => 'transform', 'icon_one' => 'fa-users-viewfinder', 'icon_two' => 'fa-regular fa-clock'],
            ];
        @endphp

        @forelse(($price ?? collect()) as $plan)
            @php $style = $styles[$loop->index % count($styles)]; @endphp
            <div class="card {{ $style['card'] }}">
                <div class="card-badge badge-price">
                    <h3>{{ $plan->name }}</h3>
                </div>
                <div class="card-header">
                    <div class="price">₹ {{ number_format((float) $plan->price, 0) }} <span>+ Tax</span></div>
                    <div class="tax-info">{{ $plan->deration ?? '' }} Week</div>
                </div>
                <div class="card-body">
                    <div class="feature">
                        <div class="feature-icon"><i class="fa-solid {{ $style['icon_one'] }}"></i></div>
                        <div class="feature-text">{{ $plan->description }}</div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon"><i class="{{ $style['icon_two'] }}"></i></div>
                        <div class="feature-text">{{ $plan->deration ?? 'Flexible Timings' }} Weeks</div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <div class="feature-text"> {{ $plan->course_limit ?? 0 }} courses</div>
                    </div>
                    <button class="btn-choose" data-plan-id="{{ $plan->id }}">Choose Plan</button>
                    <div class="plan-status text-muted" data-plan-status="{{ $plan->id }}"></div>
                    <div class="razorpay-logo">
                        <i class="fa-brands fa-first-order-alt razorpay-icon"></i> Razorpay
                    </div>
                </div>
            </div>
        @empty
            <div class="card no-data">
                <div class="card-body text-center">
                    <p>No plans available yet.</p>
                </div>
            </div>
        @endforelse
    </div>
    </main>
@endsection