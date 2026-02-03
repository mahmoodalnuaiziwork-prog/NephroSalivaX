@extends('layouts.app')

@section('title', __('auth.home'))

@section('content')
<div class="container mt-5 mb-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold">{{ __('auth.home_welcome') }}</h2>
        <p class="text-muted">{{ __('auth.home_subtitle') }}</p>
    </div>

    <div class="text-center mb-4">
        <button id="selectAllBtn" class="btn btn-outline-primary btn-sm me-2">
            <i class="fas fa-check-double"></i> {{ __('auth.select_all') }}
        </button>
        <button id="deselectAllBtn" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-times"></i> {{ __('auth.deselect_all') }}
        </button>
    </div>

    <div class="row g-3">
        @php
            $steps = [
                __('auth.step_sample_morning'),
                __('auth.step_fast_before'),
                __('auth.step_rinse_water'),
                __('auth.step_wait_10min'),
                __('auth.step_swab_cotton'),
                __('auth.step_no_squeeze'),
                __('auth.step_pass_strip'),
                __('auth.step_2_3_drops'),
                __('auth.step_wait_result'),
                __('auth.step_take_photo'),
            ];
        @endphp

        @foreach($steps as $index => $step)
        <div class="col-md-6 col-lg-4">
            <div class="card step-card p-3 shadow-sm d-flex align-items-start gap-3" 
                 data-step="{{ $index + 1 }}">
                <input type="checkbox" id="step-{{ $index + 1 }}" class="step-checkbox">
                <label for="step-{{ $index + 1 }}" class="step-text mb-0 d-block w-100" style="cursor: pointer;">
                    <strong>{{ $index + 1 }}.</strong> {{ $step }}
                </label>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('scan') }}" id="startBtn" class="btn btn-gradient btn-lg d-flex align-items-center justify-content-center gap-2" style="pointer-events: none; opacity:0.5;">
            <i class="fa-solid fa-camera"></i>
            {{ __('auth.start_now') }}
        </a>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stepCards = document.querySelectorAll('.step-card');
    const checkboxes = document.querySelectorAll('.step-checkbox');
    const startBtn = document.getElementById('startBtn');
    const selectAllBtn = document.getElementById('selectAllBtn');
    const deselectAllBtn = document.getElementById('deselectAllBtn');

    sessionStorage.removeItem('homeChecklistState');
    localStorage.removeItem('homeChecklistState');

    resetAllCheckboxes();

    updateStartButton();

    selectAllBtn.addEventListener('click', function() {
        checkAllSteps();
        showTempMessage('{{ __("auth.all_selected") }}', 'success');
    });

    deselectAllBtn.addEventListener('click', function() {
        uncheckAllSteps();
        showTempMessage('{{ __("auth.all_deselected") }}', 'info');
    });

    stepCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.type === 'checkbox') return;
            
            const checkbox = this.querySelector('.step-checkbox');
            if (checkbox) {
                checkbox.checked = !checkbox.checked;
                updateCheckboxVisuals(checkbox);
                updateStartButton();
            }
        });
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            updateCheckboxVisuals(this);
            updateStartButton();
        });
    });

    document.querySelectorAll('.step-text').forEach(label => {
        label.addEventListener('click', function(e) {
            e.stopPropagation(); 
            const checkbox = this.previousElementSibling;
            if (checkbox && checkbox.type === 'checkbox') {
                checkbox.checked = !checkbox.checked;
                updateCheckboxVisuals(checkbox);
                updateStartButton();
            }
        });
    });

    function updateCheckboxVisuals(checkbox) {
        const label = checkbox.closest('.step-card');
        if (checkbox.checked) {
            label.style.backgroundColor = '#f0f8ff';
            label.style.borderColor = '#0d6efd';
        } else {
            label.style.backgroundColor = '';
            label.style.borderColor = '';
        }
    }

    function updateStartButton() {
        const allChecked = Array.from(checkboxes).every(c => c.checked);
        
        if (allChecked) {
            startBtn.style.pointerEvents = 'auto';
            startBtn.style.opacity = '1';
            startBtn.classList.add('btn-pulse');
            
            showCompletionMessage();
        } else {
            startBtn.style.pointerEvents = 'none';
            startBtn.style.opacity = '0.5';
            startBtn.classList.remove('btn-pulse');
        }
    }

    function showCompletionMessage() {
        const existingMessage = document.querySelector('.completion-message');
        if (existingMessage) return;
        
        const message = document.createElement('div');
        message.className = 'completion-message alert alert-success mt-3';
        message.style.maxWidth = '400px';
        message.style.margin = '0 auto';
        message.innerHTML = `
            <i class="fas fa-check-circle me-2"></i>
            <strong>${getCompletionText()}</strong>
        `;
        
        startBtn.parentNode.insertBefore(message, startBtn.nextSibling);
        
        setTimeout(() => {
            message.remove();
        }, 5000);
    }

    function getCompletionText() {
        const currentLang = document.documentElement.lang || 'ar';
        return currentLang === 'ar' 
            ? '🎉 ممتاز! لقد أكملت جميع الخطوات، يمكنك الآن البدء بالفحص'
            : '🎉 Excellent! You have completed all steps, you can now start the test';
    }

    function checkAllSteps() {
        checkboxes.forEach(cb => {
            cb.checked = true;
            updateCheckboxVisuals(cb);
        });
        updateStartButton();
    }

    function uncheckAllSteps() {
        checkboxes.forEach(cb => {
            cb.checked = false;
            updateCheckboxVisuals(cb);
        });
        updateStartButton();
    }

    function resetAllCheckboxes() {
        checkboxes.forEach(cb => {
            cb.checked = false;
            const label = cb.closest('.step-card');
            label.style.backgroundColor = '';
            label.style.borderColor = '';
        });
    }

    function showTempMessage(text, type = 'info') {
        const existingMsg = document.querySelector('.temp-message');
        if (existingMsg) {
            existingMsg.remove();
        }
        
        const message = document.createElement('div');
        message.className = `temp-message alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
        message.style.zIndex = '9999';
        message.style.minWidth = '300px';
        message.innerHTML = `
            ${text}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(message);
        
        setTimeout(() => {
            if (message.parentNode) {
                message.remove();
            }
        }, 2000);
    }
});
</script>

<style>
.step-card {
    border-radius: 15px;
    transition: all 0.3s;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 20px;
    border: 2px solid transparent;
    background: white;
}

.step-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    border-color: #e0e0e0;
}

.step-card:active {
    transform: translateY(0);
}

.step-checkbox {
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: #0d6efd;
}

.step-text {
    font-size: 14px;
    color: #555;
    margin: 0;
    user-select: none;
    flex: 1;
}

#selectAllBtn, #deselectAllBtn {
    padding: 8px 15px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s;
}

#selectAllBtn:hover {
    background-color: #0d6efd;
    color: white;
    transform: translateY(-2px);
}

#deselectAllBtn:hover {
    background-color: #6c757d;
    color: white;
    transform: translateY(-2px);
}

.btn-gradient {
    background: linear-gradient(90deg, #0d6efd, #0a58ca);
    color: white;
    border-radius: 12px;
    padding: 12px 25px;
    font-weight: 600;
    font-size: 18px;
    transition: all 0.3s;
    border: none;
    position: relative;
    overflow: hidden;
}

.btn-gradient:hover {
    background: linear-gradient(90deg, #0a58ca, #0d6efd);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}

.btn-gradient:active {
    transform: translateY(0);
}

.btn-gradient.btn-pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(13, 110, 253, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(13, 110, 253, 0);
    }
}

input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    width: 22px;
    height: 22px;
    border: 2px solid #ddd;
    border-radius: 6px;
    background-color: white;
    cursor: pointer;
    position: relative;
    transition: all 0.3s;
    flex-shrink: 0;
}

input[type="checkbox"]:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

input[type="checkbox"]:checked::after {
    content: '✓';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    font-size: 14px;
    font-weight: bold;
}

.completion-message {
    animation: fadeInUp 0.5s;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.temp-message {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* responsive */
@media (max-width: 768px) {
    .step-card {
        padding: 12px 15px;
    }
    
    .step-text {
        font-size: 13px;
    }
    
    .btn-gradient {
        padding: 10px 20px;
        font-size: 16px;
    }
    
    #selectAllBtn, #deselectAllBtn {
        padding: 6px 12px;
        font-size: 14px;
    }
}
</style>
@endsection