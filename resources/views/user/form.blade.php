@extends('layouts.app')

@section('content')

<style>
/* ================= FORM PENILAIAN ================= */

.form-wrapper {
    max-width: 900px;
    margin: auto;
}

.form-header {
    text-align: center;
    margin-bottom: 30px;
}

.form-header h2 {
    font-weight: 700;
    color: #111;
}

.form-header p {
    font-size: 14px;
    color: #6b7280;
}

.form-card {
    border-radius: 20px;
    border: 1px solid #e5e7eb;
    padding: 32px;
    background: #fff;
}

.section-title {
    font-weight: 600;
    color: #111;
    margin-bottom: 16px;
    border-left: 4px solid #111;
    padding-left: 12px;
}

.form-control {
    border-radius: 14px;
    font-size: 14px;
    padding: 10px 14px;
}

.kondisi-card {
    background: #fafafa;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 14px 16px;
    display: flex;
    gap: 10px;
    transition: .25s;
}

.kondisi-card:hover {
    background: #f9fafb;
    border-color: #111;
}

.kondisi-card input {
    margin-top: 4px;
    cursor: pointer;
}

.kondisi-card label {
    cursor: pointer;
    display: flex;
    flex-direction: column;
}

.kondisi-card .kode {
    font-size: 13px;
    font-weight: 600;
    color: #111;
}

.kondisi-card .nama {
    font-size: 13px;
    color: #6b7280;
}

.submit-area {
    border-top: 1px solid #e5e7eb;
    margin-top: 30px;
    padding-top: 20px;
    text-align: right;
}

.btn-primary {
    background: #111;
    border: none;
    border-radius: 999px;
    padding: 10px 32px;
    font-size: 14px;
    font-weight: 500;
}

.btn-primary:hover {
    background: #000;
    transform: translateY(-1px);
}

/* ===== PROGRESS BAR ===== */
.progress-wrapper {
    background: #e5e7eb;
    height: 6px;
    border-radius: 999px;
    overflow: hidden;
    margin-bottom: 20px;
}

.progress-bar {
    height: 100%;
    width: 0%;
    background: #111;
    transition: width .4s ease;
}

/* ===== STEP ===== */
.question-step {
    display: none;
    animation: slide .35s ease;
}

.question-step.active {
    display: block;
}

@keyframes slide {
    from { opacity: 0; transform: translateX(12px); }
    to { opacity: 1; transform: translateX(0); }
}

/* ===== MOBILE FULL FOCUS ===== */
@media (max-width: 768px) {
    .form-card {
        padding: 24px 18px;
        border-radius: 16px;
    }

    .kondisi-card {
        flex-direction: column;
    }
}

</style>

<div class="form-wrapper">

    <!-- HEADER -->
    <div class="form-header">
        <h2>Penilaian Kelayakan Bantuan Sosial</h2>
        <p>
            Isi data pemohon dan pilih kondisi yang sesuai untuk menentukan
            kelayakan penerima bantuan sosial.
        </p>
    </div>

        {{-- PESAN ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger rounded-4 mb-4">
            <div class="fw-semibold mb-1">
                ⚠️ Penilaian tidak dapat diproses
            </div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM -->
    <div class="card form-card">

        <form method="POST" action="{{ route('user.proses') }}">
            @csrf

            <!-- DATA DIRI -->
            <div class="mb-4">
                <div class="section-title">🧑 Data Pemohon</div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="fw-semibold mb-1">Nama Lengkap</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="{{ old('nama') }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="fw-semibold mb-1">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email') }}"
                               required>
                    </div>
                </div>
            </div>

            <!-- KONDISI -->
<div class="mb-4">
    <div class="section-title">📋 Pertanyaan Kelayakan</div>

    <div class="progress-text mb-2">
        Pertanyaan <span id="currentStep">1</span> dari {{ count($kondisi) }}
    </div>

    <!-- PROGRESS BAR -->
    <div class="progress-wrapper">
        <div class="progress-bar" id="progressBar"></div>
    </div>

    @foreach($kondisi as $index => $k)
        <div class="question-step {{ $index == 0 ? 'active' : '' }}" data-step="{{ $index }}">
            <div class="kondisi-card">
                <div>
                    <div class="fw-semibold mb-3">
                        {{ $k->nama }}
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input"
                               type="radio"
                               name="kondisi[{{ $k->kode }}]"
                               value="ya"
                               id="ya_{{ $k->id }}">
                        <label class="form-check-label" for="ya_{{ $k->id }}">
                            Ya
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input"
                               type="radio"
                               name="kondisi[{{ $k->kode }}]"
                               value="tidak"
                               id="tidak_{{ $k->id }}">
                        <label class="form-check-label" for="tidak_{{ $k->id }}">
                            Tidak
                        </label>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- NAVIGASI -->
    <div class="d-flex justify-content-between mt-4">
        <button type="button"
                class="btn btn-outline-secondary"
                id="prevBtn"
                disabled>
            ⬅ Sebelumnya
        </button>

        <button type="button"
                class="btn btn-primary"
                id="nextBtn">
            Selanjutnya ➡
        </button>
    </div>
</div>
        </form>
    </div>
</div>

<script>
let currentStep = 0;
const steps = document.querySelectorAll('.question-step');
const totalSteps = steps.length;

const nextBtn = document.getElementById('nextBtn');
const prevBtn = document.getElementById('prevBtn');
const stepText = document.getElementById('currentStep');
const progressBar = document.getElementById('progressBar');

function updateProgress() {
    const percent = ((currentStep + 1) / totalSteps) * 100;
    progressBar.style.width = percent + '%';
}

function showStep(index) {
    steps.forEach(step => step.classList.remove('active'));
    steps[index].classList.add('active');

    stepText.innerText = index + 1;
    updateProgress();

    prevBtn.disabled = index === 0;
    nextBtn.innerText =
        index === totalSteps - 1
            ? '🔍 Proses Penilaian'
            : 'Selanjutnya ➡';
}

function isAnswered() {
    return steps[currentStep]
        .querySelector('input[type="radio"]:checked') !== null;
}

nextBtn.addEventListener('click', () => {
    if (!isAnswered()) {
        alert('Silakan pilih jawaban terlebih dahulu.');
        return;
    }

    if (currentStep < totalSteps - 1) {
        currentStep++;
        showStep(currentStep);
    } else {
        nextBtn.closest('form').submit();
    }
});

prevBtn.addEventListener('click', () => {
    if (currentStep > 0) {
        currentStep--;
        showStep(currentStep);
    }
});

showStep(currentStep);
</script>


@endsection
