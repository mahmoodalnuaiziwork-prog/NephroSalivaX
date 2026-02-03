@extends('layouts.app')
@section('title', __('auth.step3_title'))

@section('content')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('auth.step3_title') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; background: #ffffff; min-height: 100vh; direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}; }
        .app { max-width: 500px; margin: 0 auto; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .header { background: #16213e; color: white; padding: 15px 20px; text-align: center; }
        .header h1 { font-size: 1.3rem; margin-bottom: 5px; color: #00adb5; }
        .top-section { display: flex; gap: 10px; padding: 15px; background: #f8f9fa; border-bottom: 1px solid #ddd; }
        .static-instructions { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px; border-radius: 10px; flex: 1; min-height: 150px; }
        .instructions-title { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; font-size: 0.95rem; font-weight: bold; {{ app()->getLocale() == 'ar' ? '' : 'flex-direction: row-reverse;' }} }
        .instructions-title span { background: white; color: #667eea; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; }
        .instructions-list { display: flex; flex-direction: column; gap: 6px; }
        .instruction-item { display: flex; align-items: flex-start; gap: 8px; font-size: 0.85rem; line-height: 1.3; {{ app()->getLocale() == 'ar' ? '' : 'flex-direction: row-reverse;' }} }
        .instruction-item::before { content: "•"; color: #00adb5; font-size: 1.1rem; margin-top: -1px; flex-shrink: 0; }
        .camera-status { flex: 1; display: flex; flex-direction: column; gap: 10px; }
        .status-item { display: flex; flex-direction: column; background: white; padding: 12px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); }
        .status-header { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; {{ app()->getLocale() == 'ar' ? '' : 'flex-direction: row-reverse;' }} }
        .status-icon { width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; background: #f0f2f5; }
        .status-header span:last-child { font-size: 0.9rem; font-weight: 600; color: #333; }
        .status-value { font-weight: bold; font-size: 1.1rem; color: #16213e; text-align: center; margin-bottom: 5px; }
        .light-value { color: #ff9800; }
        .stability-value { color: #2196F3; }
        .progress-bar { width: 100%; height: 6px; background: #e0e0e0; border-radius: 3px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 3px; transition: width 0.3s ease; }
        .light-progress { background: linear-gradient(90deg, #ff9800, #ffc107); }
        .stability-progress { background: linear-gradient(90deg, #2196F3, #03A9F4); }
        .camera-container { position: relative; background: #000; height: 400px; overflow: hidden; }
        #video, #captured-image { width: 100%; height: 100%; object-fit: cover; }
        #captured-image { display: none; }
        
        .reading-area {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 500px;
            height: 260px;
            border: 3px solid #ff6b6b;
            border-radius: 12px;
            pointer-events: none;
            background: rgba(255, 107, 107, 0.05);
        }
        
        .division-line {
            position: absolute;
            top: 10%;
            bottom: 10%;
            width: 3px;
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 0 8px rgba(0,0,0,0.5);
        }
        
        .line-left { left: 33%; }
        .line-right { left: 67%; }
        
        .reading-zone {
            position: absolute;
            top: 10%;
            bottom: 10%;
            width: 30%;
            background: rgba(255, 255, 255, 0.1);
            border: 2px dashed rgba(255, 255, 255, 0.5);
            border-radius: 6px;
        }
        
        .cc-zone { left: 0.4%; }
        .c-zone { left: 35%; }
        .u-zone { left: 68%; }
        
        .section-label {
            position: absolute;
            top: -40px;
            color: white;
            font-weight: bold;
            font-size: 1rem;
            text-shadow: 1px 1px 4px rgba(0,0,0,1);
            background: rgba(0,0,0,0.7);
            padding: 5px 15px;
            border-radius: 10px;
            text-align: center;
            min-width: 80px;
            border: 2px solid white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        
        .section-label small { display: block; font-size: 0.8rem; font-weight: normal; margin-top: 3px; opacity: 0.9; }
        .cc-label { left: 17%; transform: translateX(-50%); }
        .c-label { left: 50%; transform: translateX(-50%); }
        .u-label { left: 83%; transform: translateX(-50%); }
        
        .controls { padding: 20px; background: white; display: flex; justify-content: center; gap: 15px; border-bottom: 1px solid #eee; }
        .control-btn {
            padding: 12px 35px;
            font-size: 1rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: bold;
            transition: all 0.3s;
            background: #00adb5;
            color: white;
            min-width: 160px;
            justify-content: center;
            {{ app()->getLocale() == 'ar' ? '' : 'flex-direction: row-reverse;' }}
        }
        
        .control-btn:hover { background: #0097a7; transform: translateY(-2px); }
        .retake-btn { background: #6c5ce7; display: none; }
        .retake-btn:hover { background: #5b4fcf; }
        
        .colors-section { padding: 25px; background: #f8f9fa; display: none; }
        .colors-title { text-align: center; margin-bottom: 25px; color: #16213e; font-size: 1.3rem; }
        .colors-display { display: flex; flex-wrap: wrap; justify-content: center; gap: 25px; margin-top: 10px; }
        .color-item { display: flex; flex-direction: column; align-items: center; min-width: 140px; padding: 20px 15px; background: white; border-radius: 15px; box-shadow: 0 6px 20px rgba(0,0,0,0.12); margin: 5px; }
        .color-box { width: 90px; height: 90px; border-radius: 12px; border: 4px solid white; box-shadow: 0 8px 20px rgba(0,0,0,0.2); margin-bottom: 15px; }
        .color-name { font-weight: bold; font-size: 1rem; color: #16213e; text-align: center; width: 100%; }
        
        .results-section { padding: 25px; background: #f8f9fa; display: none; border-top: 3px solid #e0e0e0; }
        .results-title { text-align: center; margin-bottom: 25px; color: #16213e; font-size: 1.3rem; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .result-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 6px 20px rgba(0,0,0,0.12); margin-bottom: 20px; }
        .result-status { text-align: center; margin-bottom: 20px; padding: 15px; border-radius: 10px; font-weight: bold; font-size: 1.2rem; }
        .status-normal { background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%); color: #155724; border: 2px solid #c3e6cb; }
        .status-warning { background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%); color: #856404; border: 2px solid #ffeaa7; }
        .status-danger { background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%); color: #721c24; border: 2px solid #f5c6cb; }
        .result-details { display: flex; flex-direction: column; gap: 15px; }
        .result-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid; }
        .result-item.cc { border-left-color: #ff6b6b; }
        .result-item.c { border-left-color: #6c5ce7; }
        .result-item.u { border-left-color: #00b894; }
        .result-label { display: flex; align-items: center; gap: 10px; font-weight: 600; }
        .result-circle { width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: white; font-weight: bold; }
        .result-value { font-weight: bold; font-size: 1.1rem; }
        .result-description { font-size: 0.9rem; color: #666; margin-top: 5px; text-align: center; padding: 10px; background: rgba(0,0,0,0.03); border-radius: 5px; }
        .actions { display: flex; gap: 15px; justify-content: center; margin-top: 20px; }
        .action-btn { padding: 12px 25px; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.3s; font-size: 0.95rem; }
        .save-btn { background: linear-gradient(135deg, #00b894 0%, #00a085 100%); color: white; }
        
        .message {
            position: fixed;
            top: 20px;
            {{ app()->getLocale() == 'ar' ? 'right: 50%' : 'left: 50%' }};
            transform: {{ app()->getLocale() == 'ar' ? 'translateX(50%)' : 'translateX(-50%)' }};
            background: white;
            padding: 12px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            display: none;
            z-index: 1000;
            {{ app()->getLocale() == 'ar' ? 'border-right: 4px solid #00adb5' : 'border-left: 4px solid #00adb5' }};
            text-align: center;
            max-width: 90%;
        }
        
        @media (max-width: 600px) {
            .top-section { flex-direction: column; }
            .camera-container { height: 350px; }
            .reading-area { width: 340px; height: 190px; }
            .static-instructions { min-height: auto; }
            .controls { flex-wrap: wrap; }
            .control-btn { min-width: 140px; padding: 10px 25px; }
            .colors-display { gap: 20px; }
            .color-item { min-width: 120px; padding: 15px 12px; }
            .color-box { width: 80px; height: 80px; }
        }
    </style>
</head>
<body>
    <form id="test-form" style="display: none;">
        @csrf
    </form>
    <div class="app">
        <div class="header">
            <h1>{{ __('auth.footer_detail_1') }}</h1>
            <p>{{ __('auth.place_strip') }}</p>
        </div>
        
        <div class="top-section">
            <div class="static-instructions">
                <div class="instructions-title"><span>📋</span>{{ __('auth.important_instructions') }}</div>
                <div class="instructions-list">
                    <div class="instruction-item">{{ __('auth.static1') }}</div>
                    <div class="instruction-item">{{ __('auth.static2') }}</div>
                    <div class="instruction-item">{{ __('auth.static3') }}</div>
                </div>
            </div>
            
            <div class="camera-status">
                <div class="status-item" id="light-status">
                    <div class="status-header"><span class="status-icon">☀️</span><span>{{ __('auth.light') }}</span></div>
                    <div class="status-value light-value" id="light-value">0%</div>
                    <div class="progress-bar"><div class="progress-fill light-progress" id="light-progress" style="width: 0%"></div></div>
                </div>
                <div class="status-item" id="stability-status">
                    <div class="status-header"><span class="status-icon">📊</span><span>{{ __('auth.stability') }}</span></div>
                    <div class="status-value stability-value" id="stability-value">0%</div>
                    <div class="progress-bar"><div class="progress-fill stability-progress" id="stability-progress" style="width: 0%"></div></div>
                </div>
            </div>
        </div>
        
        <div class="camera-container">
            <video id="video" autoplay playsinline muted></video>
            <img id="captured-image" alt="{{ __('auth.captured_image') }}">
            <div class="reading-area">
                <div class="division-line line-left"></div>
                <div class="division-line line-right"></div>
                <div class="reading-zone cc-zone"></div>
                <div class="reading-zone c-zone"></div>
                <div class="reading-zone u-zone"></div>
                <div class="section-label cc-label">CC<br><small>{{ __('auth.cystatin') ?? 'سيستاتين' }}</small></div>
                <div class="section-label c-label">C<br><small>{{ __('auth.creatinine') ?? 'كرياتنين' }}</small></div>
                <div class="section-label u-label">U<br><small>{{ __('auth.urea') ?? 'يوريا' }}</small></div>
            </div>
        </div>
        
        <div class="controls">
            <button id="check-btn" class="control-btn"><span>🔍</span><span>{{ __('auth.scan_now') }}</span></button>
            <button id="retake-btn" class="control-btn retake-btn"><span>🔄</span><span>{{ __('auth.retake') }}</span></button>
        </div>
        
        <div class="colors-section" id="colors-section">
            <h2 class="colors-title">🎯 {{ __('auth.strip_colors') }}</h2>
            <div class="colors-display" id="colors-display"></div>
        </div>
        
        <div class="results-section" id="results-section">
            <h2 class="results-title"><span>📊</span>{{ __('auth.test_results') }}</h2>
            <div class="result-container">
                <div class="result-status" id="result-status"></div>
                <div class="result-details" id="result-details"></div>
                <div class="result-description" id="result-description"></div>
                <div class="actions">
                    <button class="action-btn save-btn" id="save-btn"><span>💾</span><span>{{ __('auth.save_results') }}</span></button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="message" id="message"></div>
    <canvas id="canvas" style="display: none;"></canvas>

    <script>
    const currentLang = "{{ app()->getLocale() }}" || 'ar';
    
    const translations = {
        camera_ready: "{{ __('auth.camera_ready') }}",
        camera_error: "{{ __('auth.camera_error') }}",
        conditions_warning: "{{ __('auth.conditions_warning') }}",
        colors_detected: "{{ __('auth.colors_detected') }}",
        no_colors: "{{ __('auth.no_colors') }}",
        place_strip_again: "{{ __('auth.place_strip_again') }}",
        high_motion: "{{ __('auth.high_motion') }}",
        medium: "{{ __('auth.medium') }}",
        stable: "{{ __('auth.stable') }}",
        no_colors_detected: "{{ __('auth.no_colors_detected') }}",
        
        section_names: [
            "{{ __('auth.section_cc') }}",
            "{{ __('auth.section_c') }}",
            "{{ __('auth.section_u') }}"
        ],
        
        color_yellow: "{{ __('auth.color_yellow') }}",
        color_red: "{{ __('auth.color_red') }}",
        color_pink: "{{ __('auth.color_pink') }}",
        color_purple: "{{ __('auth.color_purple') }}",
        color_transparent: "{{ __('auth.color_transparent') }}",
        color_white: "{{ __('auth.color_white') }}",
        
        normal_kidney: "{{ __('auth.normal_kidney') }}",
        early_kidney_issue: "{{ __('auth.early_kidney_issue') }}",
        kidney_impairment: "{{ __('auth.kidney_impairment') }}",
        severe_kidney_damage: "{{ __('auth.severe_kidney_damage') }}",
        elevated_urea_cystatin: "{{ __('auth.elevated_urea_cystatin') }}",
        elevated_urea_creatinine: "{{ __('auth.elevated_urea_creatinine') }}",
        sharp_urea_elevation: "{{ __('auth.sharp_urea_elevation') }}",
        unspecified_condition: "{{ __('auth.unspecified_condition') }}",
        
        rec_normal_1: "{{ __('auth.rec_normal_1') }}",
        rec_normal_2: "{{ __('auth.rec_normal_2') }}",
        rec_normal_3: "{{ __('auth.rec_normal_3') }}",
        rec_normal_4: "{{ __('auth.rec_normal_4') }}",
        
        rec_warning_1: "{{ __('auth.rec_warning_1') }}",
        rec_warning_2: "{{ __('auth.rec_warning_2') }}",
        rec_warning_3: "{{ __('auth.rec_warning_3') }}",
        rec_warning_4: "{{ __('auth.rec_warning_4') }}",
        rec_warning_5: "{{ __('auth.rec_warning_5') }}",
        
        rec_danger_1: "{{ __('auth.rec_danger_1') }}",
        rec_danger_2: "{{ __('auth.rec_danger_2') }}",
        rec_danger_3: "{{ __('auth.rec_danger_3') }}",
        rec_danger_4: "{{ __('auth.rec_danger_4') }}",
        rec_danger_5: "{{ __('auth.rec_danger_5') }}",
        rec_danger_6: "{{ __('auth.rec_danger_6') }}",
        
        rec_critical_1: "{{ __('auth.rec_critical_1') }}",
        rec_critical_2: "{{ __('auth.rec_critical_2') }}",
        rec_critical_3: "{{ __('auth.rec_critical_3') }}",
        rec_critical_4: "{{ __('auth.rec_critical_4') }}",
        rec_critical_5: "{{ __('auth.rec_critical_5') }}",
        
        desc_kidney_impairment: "{{ __('auth.desc_kidney_impairment') }}",
        desc_severe_damage: "{{ __('auth.desc_severe_damage') }}",
        desc_early_issue: "{{ __('auth.desc_early_issue') }}",
        desc_normal_kidney: "{{ __('auth.desc_normal_kidney') }}",
        desc_elevated_urea_cystatin: "{{ __('auth.desc_elevated_urea_cystatin') }}",
        desc_elevated_urea_creatinine: "{{ __('auth.desc_elevated_urea_creatinine') }}",
        desc_sharp_urea_elevation: "{{ __('auth.desc_sharp_urea_elevation') }}",
        desc_unspecified: "{{ __('auth.desc_unspecified') }}",
        
        biomarker_cc: "{{ __('auth.biomarker_cc') }}",
        biomarker_c: "{{ __('auth.biomarker_c') }}",
        biomarker_u: "{{ __('auth.biomarker_u') }}",
        
        status_normal: "{{ __('auth.status_normal') }}",
        status_elevated: "{{ __('auth.status_elevated') }}",
        status_high: "{{ __('auth.status_high') }}",
        status_critical: "{{ __('auth.status_critical') }}",
        status_unknown: "{{ __('auth.status_unknown') }}",
        
        analyzing_colors: "{{ __('auth.analyzing_colors') }}",
        save_success: "{{ __('auth.save_success') }}",
        save_error: "{{ __('auth.save_error') }}",
        test_results: "{{ __('auth.test_results') }}",
        save_results: "{{ __('auth.save_results') }}",
        strip_colors: "{{ __('auth.strip_colors') }}",
        
        retest_better_lighting: "{{ __('auth.retest_better_lighting') }}",
        ensure_strip_validity: "{{ __('auth.ensure_strip_validity') }}",
        consult_doctor_assessment: "{{ __('auth.consult_doctor_assessment') }}"
    };
    
    const video = document.getElementById('video');
    const capturedImage = document.getElementById('captured-image');
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const checkBtn = document.getElementById('check-btn');
    const retakeBtn = document.getElementById('retake-btn');
    const colorsSection = document.getElementById('colors-section');
    const colorsDisplay = document.getElementById('colors-display');
    const message = document.getElementById('message');
    const resultsSection = document.getElementById('results-section');
    const resultStatus = document.getElementById('result-status');
    const resultDetails = document.getElementById('result-details');
    const resultDescription = document.getElementById('result-description');
    const saveBtn = document.getElementById('save-btn');
    const lightValue = document.getElementById('light-value');
    const lightProgress = document.getElementById('light-progress');
    const stabilityValue = document.getElementById('stability-value');
    const stabilityProgress = document.getElementById('stability-progress');
    
    let capturedImageData = null;
    let checkInterval;
    let brightnessHistory = [];
    let motionHistory = [];
    let lastFrameData = null;
    let currentTestSections = [];
    let currentAnalysisResult = null;
    
function getStripColorName(r, g, b) {
    console.log(`🔍 قراءة: R=${r}, G=${g}, B=${b}`);
    
    if (r > 220 && g > 220 && b > 220) {
        const diff = Math.max(r, g, b) - Math.min(r, g, b);
        if (diff < 30) {
            console.log(`⚪ أبيض`);
            return translations.color_white;
        }
        console.log(`🔵 شفاف`);
        return translations.color_transparent;
    }

    if (r > 60 && g > 50) {  
        const redGreenDiff = Math.abs(r - g);
        const blueDiffFromAvg = ((r + g) / 2) - b;
        
        if (redGreenDiff < 50 && blueDiffFromAvg > 20) {
            console.log(`🟡 أصفر (R-G=${redGreenDiff}, B أقل بـ${blueDiffFromAvg})`);
            return translations.color_yellow;
        }
    }
    
    if (r > 100) {
        const redDominance = (r - g) + (r - b);
        if (redDominance > 50 && r > g + 30 && r > b + 30) {
            console.log(`🔴 أحمر (تفوق=${redDominance})`);
            return translations.color_red;
        }
    }
    
    if (r > 80 && b > 80) {  
        if (b >= r) {  
            console.log(`🟣 بنفسجي (B=${b} ≥ R=${r})`);
            return translations.color_purple;
        } else { 
            console.log(`💖 وردي (R=${r} > B=${b})`);
            return translations.color_pink;
        }
    }
    
    if (r > 80 && g > 70 && b < Math.min(r, g) - 30) {
        console.log(`🟡 أصفر إضافي`);
        return translations.color_yellow;
    }
    
    const maxVal = Math.max(r, g, b);
    
    if (maxVal === r && r > 150) {
        if (b > 100) {
            console.log(`💖 وردي نهائي`);
            return translations.color_pink;
        }
        console.log(`🔴 أحمر نهائي`);
        return translations.color_red;
    }
    
    if (maxVal === g && g > 140 && r > 100) {
        console.log(`🟡 أصفر نهائي`);
        return translations.color_yellow;
    }
    
    if (maxVal === b && b > 120 && r > 80) {
        console.log(`🟣 بنفسجي نهائي`);
        return translations.color_purple;
    }
    
    console.log(`❓ غير معروف`);
    return translations.status_unknown;
}
    function readColorFromArea(x, y, width, height) {
        const imageData = ctx.getImageData(x, y, width, height);
        const data = imageData.data;
        
        let totalR = 0, totalG = 0, totalB = 0;
        let count = 0;
        
        for (let i = 0; i < data.length; i += 4) {
            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];
            
            totalR += r;
            totalG += g;
            totalB += b;
            count++;
        }
        
        if (count === 0) {
            return { r: 255, g: 255, b: 255 };
        }
        
        const avgR = Math.round(totalR / count);
        const avgG = Math.round(totalG / count);
        const avgB = Math.round(totalB / count);
        
        return { r: avgR, g: avgG, b: avgB };
    }
    
    function rgbToHex(r, g, b) {
        return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1).toUpperCase();
    }
    
function getDominantColor(r, g, b) {
    const maxValue = Math.max(r, g, b);
    if (maxValue > 200) {
        const factor = 200 / maxValue;
        r = Math.min(255, r * factor);
        g = Math.min(255, g * factor);
        b = Math.min(255, b * factor);
    }
    
    const avg = (r + g + b) / 3;
    const contrast = 1.2;
    
    r = Math.min(255, Math.max(0, avg + (r - avg) * contrast));
    g = Math.min(255, Math.max(0, avg + (g - avg) * contrast));
    b = Math.min(255, Math.max(0, avg + (b - avg) * contrast));
    
    return { r: Math.round(r), g: Math.round(g), b: Math.round(b) };
}

function readStripSections() {
    const width = canvas.width;
    const height = canvas.height;
    
    const readX = width * 0.08;
    const readY = height * 0.25;
    const readWidth = width * 0.84;
    const readHeight = height * 0.5;
    
    const partWidth = readWidth / 3;
    const sections = [];
    const margin = partWidth * 0.15;
    
    for (let i = 0; i < 3; i++) {
        const partX = readX + (i * partWidth) + (margin * 0.3);
        const partW = partWidth - (margin * 0.6);
        
        const readings = [];
        for (let j = 0; j < 5; j++) {
            const sampleX = partX + (partW * 0.05) + (j * partW * 0.15);
            const sampleW = partW * 0.12;
            const sampleY = readY + (readHeight * 0.1);
            const sampleH = readHeight * 0.8;
            
            const color = readColorFromArea(sampleX, sampleY, sampleW, sampleH);
            const enhancedColor = getDominantColor(color.r, color.g, color.b);
            readings.push(enhancedColor);
        }
        
        const avgR = Math.round(readings.reduce((sum, c) => sum + c.r, 0) / readings.length);
        const avgG = Math.round(readings.reduce((sum, c) => sum + c.g, 0) / readings.length);
        const avgB = Math.round(readings.reduce((sum, c) => sum + c.b, 0) / readings.length);
        
        const colorName = getStripColorName(avgR, avgG, avgB);
        const hexColor = rgbToHex(avgR, avgG, avgB);
        
        sections.push({
            section: i,
            r: avgR,
            g: avgG,
            b: avgB,
            hex: hexColor,
            name: colorName,
            sectionName: translations.section_names[i],
            sectionCode: ['CC', 'C', 'U'][i],
            rgb: `${avgR}, ${avgG}, ${avgB}`
        });
    }
    
    return sections;
}
    
    function analyzeResults(sections) {
        const ccColor = sections[0]?.name || "";
        const cColor = sections[1]?.name || "";
        const uColor = sections[2]?.name || "";
        
        let result = {
            status: '',
            title: '',
            description: '',
            recommendations: [],
            details: []
        };
        
        const isNormalColor = (color) => {
            return color === translations.color_yellow || 
                   color === translations.color_transparent || 
                   color === translations.color_white;
        };
        
        const isPink = (color) => {
            return color === translations.color_pink;
        };
        
        const isRed = (color) => {
            return color === translations.color_red;
        };
        
        const isPurple = (color) => {
            return color === translations.color_purple;
        };
        
        const getColorLevel = (color) => {
            if (isNormalColor(color)) return 'normal';
            if (isPink(color)) return 'warning';
            if (isPurple(color)) return 'danger';
            if (isRed(color)) return 'critical';
            return 'unknown';
        };
        
        if (isRed(uColor) && isPurple(cColor) && isNormalColor(ccColor)) {
            result.status = 'danger';
            result.title = translations.kidney_impairment;
            result.description = translations.desc_kidney_impairment;
            result.recommendations = [
                translations.rec_danger_1,
                translations.rec_danger_2,
                translations.rec_danger_3,
                translations.rec_danger_4,
                translations.rec_danger_5,
                translations.rec_danger_6
            ];
        }
        
        else if (isRed(uColor) && isRed(cColor) && isRed(ccColor)) {
            result.status = 'critical';
            result.title = translations.severe_kidney_damage;
            result.description = translations.desc_severe_damage;
            result.recommendations = [
                translations.rec_critical_1,
                translations.rec_critical_2,
                translations.rec_critical_3,
                translations.rec_critical_4,
                translations.rec_critical_5
            ];
        }
        
        else if (isNormalColor(uColor) && isPink(ccColor) && isPink(cColor)) {
            result.status = 'warning';
            result.title = translations.early_kidney_issue;
            result.description = translations.desc_early_issue;
            result.recommendations = [
                translations.rec_warning_1,
                translations.rec_warning_2,
                translations.rec_warning_3,
                translations.rec_warning_4,
                translations.rec_warning_5
            ];
        }
        
        else if (isNormalColor(uColor) && isNormalColor(ccColor) && isNormalColor(cColor)) {
            result.status = 'normal';
            result.title = translations.normal_kidney;
            result.description = translations.desc_normal_kidney;
            result.recommendations = [
                translations.rec_normal_1,
                translations.rec_normal_2,
                translations.rec_normal_3,
                translations.rec_normal_4
            ];
        }
        
        else if (isPink(uColor) && isPink(ccColor) && isNormalColor(cColor)) {
            result.status = 'warning';
            result.title = translations.elevated_urea_cystatin;
            result.description = translations.desc_elevated_urea_cystatin;
            result.recommendations = [
                translations.rec_warning_1,
                translations.rec_warning_2,
                translations.rec_warning_3,
                translations.rec_warning_4
            ];
        }
        
        else if (isPink(uColor) && isNormalColor(ccColor) && isPink(cColor)) {
            result.status = 'warning';
            result.title = translations.elevated_urea_creatinine;
            result.description = translations.desc_elevated_urea_creatinine;
            result.recommendations = [
                translations.rec_warning_1,
                translations.rec_warning_2,
                translations.rec_warning_3,
                translations.rec_warning_4
            ];
        }
        
        else if (isPurple(uColor) && isNormalColor(ccColor) && isNormalColor(cColor)) {
            result.status = 'danger';
            result.title = translations.sharp_urea_elevation;
            result.description = translations.desc_sharp_urea_elevation;
            result.recommendations = [
                translations.rec_danger_1,
                translations.rec_danger_2,
                translations.rec_danger_3
            ];
        }
        
        else {
            result.status = 'warning';
            result.title = translations.unspecified_condition;
            result.description = translations.desc_unspecified;
            result.recommendations = [
                translations.retest_better_lighting,
                translations.ensure_strip_validity,
                translations.consult_doctor_assessment
            ];
        }
        
        result.details = sections.map((section, index) => {
            const sectionNames = [
                translations.biomarker_cc,
                translations.biomarker_c,
                translations.biomarker_u
            ];
            const sectionCodes = ['CC', 'C', 'U'];
            
            const colorLevel = getColorLevel(section.name);
            
            let status = '';
            let statusIcon = '';
            let statusColor = '#00b894';
            
            switch(colorLevel) {
                case 'normal':
                    status = translations.status_normal;
                    statusIcon = '🟢';
                    statusColor = '#00b894';
                    break;
                case 'warning':
                    status = translations.status_elevated;
                    statusIcon = '🟡';
                    statusColor = '#ff9800';
                    break;
                case 'danger':
                    status = translations.status_high;
                    statusIcon = '🟠';
                    statusColor = '#ff6b6b';
                    break;
                case 'critical':
                    status = translations.status_critical;
                    statusIcon = '🔴';
                    statusColor = '#d63031';
                    break;
                default:
                    status = translations.status_unknown;
                    statusIcon = '⚪';
                    statusColor = '#7f8c8d';
            }
            
            return {
                name: sectionNames[index],
                code: sectionCodes[index],
                color: section.name,
                hex: section.hex,
                status: `${statusIcon} ${status}`,
                statusColor: statusColor,
                rgb: section.rgb
            };
        });
        
        return result;
    }
    
    function displayStripSections(sections) {
        colorsDisplay.innerHTML = '';
        
        sections.forEach((section, index) => {
            const colorItem = document.createElement('div');
            colorItem.className = 'color-item';
            
            let textColor = '#16213e';
            let statusColor = '#00b894';
            
            if (section.name === translations.color_red) {
                textColor = '#d63031';
                statusColor = '#d63031';
            } else if (section.name === translations.color_purple) {
                textColor = '#6c5ce7';
                statusColor = '#6c5ce7';
            } else if (section.name === translations.color_pink) {
                textColor = '#e84393';
                statusColor = '#e84393';
            } else if (section.name === translations.color_yellow) {
                textColor = '#fdcb6e';
                statusColor = '#fdcb6e';
            } else if (section.name === translations.color_transparent) {
                textColor = '#3498db';
                statusColor = '#3498db';
            } else if (section.name === translations.color_white) {
                textColor = '#636e72';
                statusColor = '#dfe6e9';
            }
            
            colorItem.innerHTML = `
                <div class="color-box" style="background-color: rgb(${section.r},${section.g},${section.b}); border: 3px solid ${statusColor}"></div>
                <div class="color-name">
                    <div style="font-size: 0.9rem; font-weight: bold; color: #2c3e50; margin-bottom: 5px;">
                        ${section.sectionName}
                    </div>
                    <div style="font-size: 1.1rem; margin: 10px 0; color: ${textColor}; font-weight: 700;">
                        ${section.name}
                    </div>
                    <div style="font-size: 0.75rem; color: #7f8c8d; background: #f8f9fa; padding: 5px; border-radius: 5px; margin: 8px 0;">
                        RGB: ${section.rgb}<br>
                        ${section.hex}
                    </div>
                </div>
            `;
            
            colorsDisplay.appendChild(colorItem);
        });
    }
    
    function displayTestResults(sections) {
        currentTestSections = sections;
        currentAnalysisResult = analyzeResults(sections);
        
        resultStatus.textContent = currentAnalysisResult.title;
        resultDescription.textContent = currentAnalysisResult.description;
        
        resultStatus.className = 'result-status';
        if (currentAnalysisResult.status === 'normal') {
            resultStatus.classList.add('status-normal');
        } else if (currentAnalysisResult.status === 'warning') {
            resultStatus.classList.add('status-warning');
        } else if (currentAnalysisResult.status === 'danger' || currentAnalysisResult.status === 'critical') {
            resultStatus.classList.add('status-danger');
        }
        
        resultDetails.innerHTML = '';
        currentAnalysisResult.details.forEach(detail => {
            const resultItem = document.createElement('div');
            resultItem.className = `result-item ${detail.code.toLowerCase()}`;
            
            resultItem.innerHTML = `
                <div class="result-label">
                    <div class="result-circle" style="background: ${detail.hex}">
                        ${detail.code}
                    </div>
                    <div>
                        <div style="font-weight: bold; font-size: 1rem;">${detail.name}</div>
                        <div style="font-size: 0.9rem; color: #666; margin-top: 3px;">${detail.color}</div>
                    </div>
                </div>
                <div class="result-value">
                    <div style="font-size: 1.1rem; font-weight: bold; color: ${detail.statusColor}">
                        ${detail.status}
                    </div>
                    <div style="font-size: 0.8rem; color: #666; margin-top: 5px;">${detail.hex}</div>
                </div>
            `;
            resultDetails.appendChild(resultItem);
        });
        
        const recommendationsDiv = document.createElement('div');
        recommendationsDiv.style.marginTop = '25px';
        recommendationsDiv.style.padding = '20px';
        recommendationsDiv.style.background = '#f8f9fa';
        recommendationsDiv.style.borderRadius = '12px';
        recommendationsDiv.style.border = '2px solid #e0e0e0';
        
        recommendationsDiv.innerHTML = `
            <h3 style="color: #16213e; margin-bottom: 15px; text-align: center; display: flex; align-items: center; justify-content: center; gap: 10px;">
                <span>📋</span>
                <span>التوصيات الطبية</span>
            </h3>
            <div style="text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }};">
                <ul style="padding-{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}: 20px;">
                    ${currentAnalysisResult.recommendations.map(rec => `
                        <li style="margin-bottom: 10px; padding: 8px 12px; background: white; border-radius: 8px; border-right: 4px solid ${
                            currentAnalysisResult.status === 'normal' ? '#00b894' : 
                            currentAnalysisResult.status === 'warning' ? '#ff9800' : 
                            '#d63031'
                        }">
                            ${rec}
                        </li>
                    `).join('')}
                </ul>
            </div>
        `;
        
        resultDetails.appendChild(recommendationsDiv);
        
        resultsSection.style.display = 'block';
        
        setTimeout(() => {
            resultsSection.scrollIntoView({ behavior: 'smooth' });
        }, 500);
    }
    
    function showMessage(text, type, duration = 3000) {
        message.textContent = text;
        message.style.borderLeftColor = 
            type === 'success' ? '#00b894' : 
            type === 'error' ? '#d63031' : 
            type === 'warning' ? '#ff9800' : '#00adb5';
        message.style.display = 'block';
        
        setTimeout(() => {
            message.style.display = 'none';
        }, duration);
    }
    
    async function startCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { 
                    facingMode: 'environment', 
                    width: { ideal: 1920 }, 
                    height: { ideal: 1080 },
                    frameRate: { ideal: 30 }
                }
            });
            video.srcObject = stream;
            showMessage(translations.camera_ready, 'info');
            startCameraMonitoring();
        } catch (error) {
            showMessage(translations.camera_error, 'error');
        }
    }
    
    function startCameraMonitoring() {
        clearInterval(checkInterval);
        checkInterval = setInterval(() => {
            if (video.readyState === video.HAVE_ENOUGH_DATA) {
                checkLightConditions();
                checkCameraStability();
            }
        }, 200);
    }
    
    function checkLightConditions() {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const data = imageData.data;
        let totalBrightness = 0;
        let count = 0;
        const sampleRate = 4;
        for (let i = 0; i < data.length; i += 4 * sampleRate) {
            const r = data[i], g = data[i + 1], b = data[i + 2];
            const brightness = 0.299 * r + 0.587 * g + 0.114 * b;
            totalBrightness += brightness;
            count++;
        }
        const avgBrightness = totalBrightness / count;
        brightnessHistory.push(avgBrightness);
        if (brightnessHistory.length > 10) brightnessHistory.shift();
        const smoothedBrightness = brightnessHistory.reduce((a, b) => a + b, 0) / brightnessHistory.length;
        let brightnessPercentage = Math.min(100, Math.max(0, Math.round((smoothedBrightness / 255) * 100)));
        lightValue.textContent = `${brightnessPercentage}%`;
        lightProgress.style.width = `${brightnessPercentage}%`;
        if (brightnessPercentage < 30) lightValue.style.color = '#f44336';
        else if (brightnessPercentage < 60) lightValue.style.color = '#ff9800';
        else lightValue.style.color = '#4CAF50';
    }
    
    function checkCameraStability() {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        const currentFrameData = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        let motionLevel = 0;
        if (lastFrameData && lastFrameData.length === currentFrameData.length) {
            let diffSum = 0;
            const sampleRate = 8;
            for (let i = 0; i < currentFrameData.length; i += 4 * sampleRate) {
                const currentR = currentFrameData[i], currentG = currentFrameData[i + 1], currentB = currentFrameData[i + 2];
                const lastR = lastFrameData[i], lastG = lastFrameData[i + 1], lastB = lastFrameData[i + 2];
                const diff = Math.abs(currentR - lastR) + Math.abs(currentG - lastG) + Math.abs(currentB - lastB);
                diffSum += diff;
            }
            motionLevel = Math.min(100, Math.round((diffSum / (currentFrameData.length / (4 * sampleRate)) / 3) * 0.1));
        }
        lastFrameData = currentFrameData.slice();
        motionHistory.push(motionLevel);
        if (motionHistory.length > 5) motionHistory.shift();
        const avgMotion = motionHistory.reduce((a, b) => a + b, 0) / motionHistory.length;
        let stabilityPercentage = Math.max(0, 100 - Math.round(avgMotion));
        stabilityValue.textContent = `${stabilityPercentage}%`;
        stabilityProgress.style.width = `${stabilityPercentage}%`;
        if (stabilityPercentage < 60) stabilityValue.style.color = '#f44336';
        else if (stabilityPercentage < 85) stabilityValue.style.color = '#ff9800';
        else stabilityValue.style.color = '#4CAF50';
    }
    
    async function saveTestResults() {
        if (!currentTestSections.length || !currentAnalysisResult) {
            showMessage(translations.no_colors, 'error');
            return;
        }

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            
            if (!csrfToken) {
                showMessage('Authentication error', 'error');
                return;
            }
            
            const testData = {
                sections: currentTestSections.map(section => ({
                    section_code: section.sectionCode,
                    color_name: section.name,
                    color_hex: section.hex,
                    rgb: `${section.r}, ${section.g}, ${section.b}`
                })),
                result: {
                    status: currentAnalysisResult.status,
                    title: currentAnalysisResult.title,
                    description: currentAnalysisResult.description,
                    recommendations: currentAnalysisResult.recommendations
                }
            };
            
            const response = await fetch("/tests/store", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(testData)
            });
            
            const result = await response.json();
            
            if (response.ok && result.success) {
                showMessage(translations.save_success, 'success');
                
                saveBtn.innerHTML = `<span>✅</span><span>${translations.save_results}</span>`;
                saveBtn.disabled = true;
                saveBtn.style.opacity = '0.7';
                saveBtn.style.cursor = 'not-allowed';
            } else {
                showMessage(result.message || translations.save_error, 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showMessage(translations.save_error, 'error');
        }
    }
    
    checkBtn.addEventListener('click', () => {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0);
        
        capturedImageData = canvas.toDataURL('image/jpeg');
        capturedImage.src = capturedImageData;
        
        video.style.display = 'none';
        capturedImage.style.display = 'block';
        
        checkBtn.style.display = 'none';
        retakeBtn.style.display = 'flex';
        
        clearInterval(checkInterval);
        
        const lightPercentage = parseInt(lightValue.textContent);
        const stabilityPercentage = parseInt(stabilityValue.textContent);
        if (lightPercentage < 40 || stabilityPercentage < 60) {
            showMessage(translations.conditions_warning, 'warning', 4000);
        }
        
        showMessage(translations.analyzing_colors, 'info', 1500);
        
        setTimeout(() => {
            const sections = readStripSections();
            displayStripSections(sections);
            colorsSection.style.display = 'block';
            
            if (sections.length > 0) {
                showMessage(translations.colors_detected, 'success', 4000);
                setTimeout(() => displayTestResults(sections), 500);
                
                saveBtn.disabled = false;
                saveBtn.style.opacity = '1';
                saveBtn.style.cursor = 'pointer';
                saveBtn.innerHTML = `<span>💾</span><span>${translations.save_results}</span>`;
            } else {
                showMessage(translations.no_colors_detected, 'error', 4000);
            }
        }, 800);
    });
    
    retakeBtn.addEventListener('click', () => {
        video.style.display = 'block';
        capturedImage.style.display = 'none';
        
        checkBtn.style.display = 'flex';
        retakeBtn.style.display = 'none';
        
        colorsSection.style.display = 'none';
        resultsSection.style.display = 'none';
        capturedImageData = null;
        currentTestSections = [];
        currentAnalysisResult = null;
        
        saveBtn.disabled = false;
        saveBtn.style.opacity = '1';
        saveBtn.style.cursor = 'pointer';
        saveBtn.innerHTML = `<span>💾</span><span>${translations.save_results}</span>`;
        
        startCameraMonitoring();
        
        showMessage(translations.place_strip_again, 'info');
    });
    
    saveBtn.addEventListener('click', saveTestResults);
    
    window.addEventListener('load', startCamera);
    window.addEventListener('beforeunload', () => {
        clearInterval(checkInterval);
        if (video.srcObject) video.srcObject.getTracks().forEach(track => track.stop());
    });
    </script>
</body>
</html>
@endsection