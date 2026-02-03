@extends('layouts.app')

@section('title', __('auth.previous_tests'))

@section('content')
<div class="container mt-5 mb-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">{{ __('auth.previous_tests') }}</h2>
        <p class="text-muted">{{ __('auth.all_saved_tests') }}</p>
    </div>

    @if($tests->isEmpty())
        <div class="text-center py-5">
            <div class="empty-state">
                <i class="fas fa-clipboard-list fa-4x text-muted mb-4"></i>
                <h4 class="text-muted">{{ __('auth.no_tests_found') }}</h4>
                <p class="text-muted">{{ __('auth.start_testing') }}</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-plus"></i> {{ __('auth.new_test') }}
                </a>
            </div>
        </div>
    @else
        <div class="alert alert-info mb-4">
            <i class="fas fa-info-circle me-2"></i>
            {{ __('auth.found_tests', ['count' => $tests->count()]) }}
        </div>

        <div class="d-flex flex-column gap-4">

            @foreach($tests as $test)
                @php
                    // استخراج البيانات من JSON
                    try {
                        $colors = is_string($test->test_color) ? json_decode($test->test_color, true) : $test->test_color;
                        $result = is_string($test->result) ? json_decode($test->result, true) : $test->result;
                    } catch (\Exception $e) {
                        $colors = ['CC' => 'غير معروف', 'C' => 'غير معروف', 'U' => 'غير معروف'];
                        $result = ['title' => 'خطأ في قراءة البيانات', 'status' => 'unknown'];
                    }
                    
                    $statusColor = '#007bff'; // لون افتراضي
                    if(isset($result['status'])) {
                        switch($result['status']) {
                            case 'normal': $statusColor = '#28a745'; break; // أخضر
                            case 'borderline': $statusColor = '#ffc107'; break; // أصفر
                            case 'mild': $statusColor = '#fd7e14'; break; // برتقالي
                            case 'early': $statusColor = '#dc3545'; break; // أحمر فاتح
                            case 'urgent': $statusColor = '#721c24'; break; // أحمر غامق
                            case 'unknown': $statusColor = '#6c757d'; break; // رمادي
                        }
                    }
                    
                    $ccColor = $colors['CC']['name'] ?? ($colors['CC'] ?? __('auth.unknown'));
                    $cColor = $colors['C']['name'] ?? ($colors['C'] ?? __('auth.unknown'));
                    $uColor = $colors['U']['name'] ?? ($colors['U'] ?? __('auth.unknown'));
                    
                    $ccHex = $colors['CC']['hex'] ?? '#FFFFFF';
                    $cHex = $colors['C']['hex'] ?? '#FFFFFF';
                    $uHex = $colors['U']['hex'] ?? '#FFFFFF';
                @endphp

                <div class="card shadow-sm rounded-4 test-card">

                    <div style="height:6px; background: {{ $statusColor }}; border-top-left-radius: 15px; border-top-right-radius: 15px;"></div>

                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <!-- <span class="badge bg-secondary">{{ __('auth.test_number') }} #{{ $test->id }}</span> -->
                                <strong class="ms-2">{{ $test->test_date->format('d-m-Y') }}</strong>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary toggle-details" 
                                        type="button" 
                                        data-target="details-{{ $test->id }}">
                                    <i class="fas fa-chevron-down"></i> {{ __('auth.show_details') }}
                                </button>
                                
                                <!-- زر الحذف
                                <button class="btn btn-sm btn-outline-danger delete-test" 
                                        type="button" 
                                        data-id="{{ $test->id }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal">
                                    <i class="fas fa-trash-alt"></i> {{ __('auth.delete') }}
                                </button> -->
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3" style="color: {{ $statusColor }}">
                            {{ $result['title'] ?? __('auth.no_result') }}
                        </h5>

                        <p class="text-muted mb-4">
                            {{ $result['description'] ?? '' }}
                        </p>

                        <div class="test-details" id="details-{{ $test->id }}" style="display: none;">
                            <div class="card card-body border-0 bg-light">
                                
                                <h6 class="fw-bold mb-3">{{ __('auth.strip_colors') }}</h6>
                                <div class="row mb-4">
                                    <div class="col-md-4 text-center mb-3">
                                        <div class="color-display mb-2 mx-auto" 
                                             style="width: 60px; height: 60px; 
                                                    background-color: {{ $ccHex }};
                                                    border: 3px solid #e83e8c; border-radius: 10px;"></div>
                                        <div>
                                            <strong>CC</strong><br>
                                            <small>{{ __('auth.cystatin') }}</small><br>
                                            <span class="badge bg-light text-dark mt-1">{{ $ccColor }}</span><br>
                                            <small class="text-muted">{{ $ccHex }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center mb-3">
                                        <div class="color-display mb-2 mx-auto" 
                                             style="width: 60px; height: 60px; 
                                                    background-color: {{ $cHex }};
                                                    border: 3px solid #6f42c1; border-radius: 10px;"></div>
                                        <div>
                                            <strong>C</strong><br>
                                            <small>{{ __('auth.creatinine') }}</small><br>
                                            <span class="badge bg-light text-dark mt-1">{{ $cColor }}</span><br>
                                            <small class="text-muted">{{ $cHex }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center mb-3">
                                        <div class="color-display mb-2 mx-auto" 
                                             style="width: 60px; height: 60px; 
                                                    background-color: {{ $uHex }};
                                                    border: 3px solid #20c997; border-radius: 10px;"></div>
                                        <div>
                                            <strong>U</strong><br>
                                            <small>{{ __('auth.urea') }}</small><br>
                                            <span class="badge bg-light text-dark mt-1">{{ $uColor }}</span><br>
                                            <small class="text-muted">{{ $uHex }}</small>
                                        </div>
                                    </div>
                                </div>

                                @if(isset($result['recommendations']) && is_array($result['recommendations']) && count($result['recommendations']) > 0)
                                    <h6 class="fw-bold mb-3">{{ __('auth.recommendations') }}</h6>
                                    <ul class="list-group list-group-flush">
                                        @foreach($result['recommendations'] as $index => $recommendation)
                                            <li class="list-group-item bg-light d-flex align-items-start">
                                                <span class="badge bg-primary me-2 mt-1">{{ $index + 1 }}</span>
                                                <span>{{ $recommendation }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <div class="mt-4 pt-3 border-top">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i> 
                                        {{ __('auth.added_on') }}: {{ $test->created_at->format('d-m-Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <!-- @php
                                $statusBadge = [
                                    'normal' => ['bg-success', __('auth.status_normal')],
                                    'borderline' => ['bg-warning text-dark', __('auth.status_borderline')],
                                    'mild' => ['bg-warning text-dark', __('auth.status_mild')],
                                    'early' => ['bg-danger', __('auth.status_early')],
                                    'urgent' => ['bg-dark', __('auth.status_urgent')],
                                    'unknown' => ['bg-secondary', __('auth.status_unknown')]
                                ];
                                
                                $status = $result['status'] ?? 'unknown';
                                $badgeClass = $statusBadge[$status][0] ?? 'bg-secondary';
                                $badgeText = $statusBadge[$status][1] ?? __('auth.unknown');
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span> -->
                            
                            <!-- وقت الإضافة -->
                            <small class="text-muted ms-3">
                                <i class="fas fa-clock"></i> {{ $test->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    @endif

</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ __('auth.confirm_delete') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>{{ __('auth.delete_confirmation_message') }}</p>
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    {{ __('auth.delete_warning') }}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> {{ __('auth.cancel') }}
                </button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i> {{ __('auth.confirm_delete_btn') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.3s, box-shadow 0.3s;
    border: none;
    margin-bottom: 1.5rem;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

.color-display {
    transition: transform 0.3s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    cursor: pointer;
}

.color-display:hover {
    transform: scale(1.1);
}

.empty-state {
    max-width: 400px;
    margin: 0 auto;
    padding: 40px 20px;
    background: #f8f9fa;
    border-radius: 15px;
}

.test-details {
    animation: fadeIn 0.5s;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.badge {
    font-size: 0.8rem;
    padding: 5px 10px;
}

.test-card {
    animation: slideIn 0.5s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.list-group-item {
    border-left: none;
    border-right: none;
    padding: 10px 15px;
}

.list-group-item:first-child {
    border-top: none;
}

.list-group-item:last-child {
    border-bottom: none;
}

.delete-test {
    transition: all 0.3s ease;
}

.delete-test:hover {
    background-color: #dc3545;
    color: white;
    transform: scale(1.05);
}

.btn-outline-danger {
    border-width: 2px;
}
</style>

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // تبديل عرض التفاصيل
    document.querySelectorAll('.toggle-details').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const detailsDiv = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (detailsDiv.style.display === 'none') {
                detailsDiv.style.display = 'block';
                icon.className = 'fas fa-chevron-up';
                this.textContent = ' {{ __('auth.hide_details') }}';
                this.prepend(icon);
            } else {
                detailsDiv.style.display = 'none';
                icon.className = 'fas fa-chevron-down';
                this.textContent = ' {{ __('auth.show_details') }}';
                this.prepend(icon);
            }
        });
    });
    
    // نسخ لون HEX عند النقر على مربع اللون
    document.querySelectorAll('.color-display').forEach(colorBox => {
        colorBox.addEventListener('click', function() {
            const hexColor = this.style.backgroundColor;
            const rgb = this.style.backgroundColor.match(/\d+/g);
            if (rgb) {
                const hex = '#' + rgb.map(x => {
                    const hex = parseInt(x).toString(16);
                    return hex.length === 1 ? '0' + hex : hex;
                }).join('');
                
                navigator.clipboard.writeText(hex).then(() => {
                    const originalColor = this.style.boxShadow;
                    this.style.boxShadow = '0 0 0 3px #28a745';
                    setTimeout(() => {
                        this.style.boxShadow = originalColor;
                    }, 500);
                });
            }
        });
    });
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.test-card').forEach(card => {
        observer.observe(card);
    });
    
    document.querySelectorAll('.delete-test').forEach(button => {
        button.addEventListener('click', function() {
            const testId = this.getAttribute('data-id');
            const deleteForm = document.getElementById('deleteForm');
            const deleteUrl = "{{ route('tests.destroy', ':id') }}".replace(':id', testId);
            deleteForm.action = deleteUrl;
            
            document.querySelector('#deleteModal .modal-body p').textContent = 
                "{{ __('auth.delete_confirmation_message') }}".replace(':id', testId);
        });
    });
    
    const deleteForm = document.getElementById('deleteForm');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> {{ __('auth.deleting') }}';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });
    }
});
</script>
@endsection