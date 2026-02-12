<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Suara Digital | E-Voting</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <style>
        /* CSS tambahan untuk menangani teks panjang dan list */
        .visi-misi {
            text-align: left;
            margin-top: 15px;
            /* Membatasi tinggi area teks agar kartu tidak memanjang ke bawah */
            max-height: 200px; 
            overflow-y: auto;
            padding-right: 5px;
        }

        .visi-misi p {
            margin-bottom: 10px;
            line-height: 1.5;
            font-size: 0.9rem;
        }

        .text-content {
            display: block;
            margin-top: 5px;
            white-space: pre-line; /* Menjaga format enter/baris baru */
            color: #555;
        }

        /* Mempercantik scrollbar agar tipis */
        .visi-misi::-webkit-scrollbar {
            width: 4px;
        }
        .visi-misi::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="top-action">
        <button class="btn-logout" onclick="showLogoutPopup()">Keluar / Batal</button>
    </div>

    <div class="header">
        <h1>Halo, {{ session('voter_name') }} 👋</h1>
        <p>SILAKAN GUNAKAN HAK SUARA ANDA DENGAN PENUH PERTIMBANGAN.</p>
    </div>

    <div class="card-container">
        @foreach($candidates as $c)
        <div class="card">

            <img src="{{ asset('storage/' . $c->photo) }}" alt="{{ $c->name }}">

            <div class="card-body" >
                <h2 class="text-center fw-bold mb-1" style="text-align: center;">{{ $c->name }}</h2>
                <!-- <div class="nim">NIM: {{ $c->nim }}</div> -->

                <div class="visi-misi">
                    <p>
                        <strong>Vision :</strong><br>
                        <span class="text-content">{!! nl2br(e($c->vision)) !!}</span>
                    </p>
                    <p>
                        <strong>Mission :</strong><br>
                        <span class="text-content">{!! nl2br(e($c->mission)) !!}</span>
                    </p>
                </div>
            </div>

            <form action="{{ route('voter.vote', $c->id) }}" method="POST" id="form-vote-{{ $c->id }}">
                @csrf
                <button type="button" class="btn-vote" onclick="confirmVote('form-vote-{{ $c->id }}')">
                    VOTE SEKARANG
                </button>
            </form>

        </div>
        @endforeach
    </div>

    {{-- POPUP KONFIRMASI --}}
    <div class="popup" id="votePopup" style="display:none;">
        <div class="popup-box">
            <h3>Konfirmasi Pilihan</h3>
            <p>Apakah Anda sudah yakin dengan pilihan yang Anda tentukan?</p>
            <div class="popup-action">
                <button class="btn-cancel" onclick="closeVotePopup()">Batal</button>
                <button class="btn-confirm" onclick="executeSubmit()">Ya, Saya Yakin</button>
            </div>
        </div>
    </div>

    {{-- POPUP TERIMA KASIH --}}
    <div class="popup" id="thanksPopup" style="display:none;">
        <div class="popup-box">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🙏</div>
            <h3>Terima Kasih</h3>
            <p>Partisipasi Anda sangat berarti dalam proses pemilihan ini. Pilihan Anda telah tersimpan.</p>
            <p><small>Sistem akan mengarahkan Anda keluar secara otomatis...</small></p>
        </div>
    </div>

    {{-- POPUP LOGOUT --}}
    <div class="popup" id="logoutPopup" style="display:none;">
        <div class="popup-box">
            <h3>Konfirmasi Keluar</h3>
            <p>Apakah Anda yakin ingin keluar dari halaman pemilihan?</p>
            <div class="popup-action">
                <button class="btn-cancel" onclick="closeLogoutPopup()">Batal</button>
                <form action="{{ route('voter.logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-confirm">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let formToSubmit = null;

        function confirmVote(formId) {
            formToSubmit = document.getElementById(formId);
            document.getElementById('votePopup').style.display = 'flex';
        }

        function closeVotePopup() {
            document.getElementById('votePopup').style.display = 'none';
        }

        function executeSubmit() {
            document.getElementById('votePopup').style.display = 'none';
            document.getElementById('thanksPopup').style.display = 'flex';
            
            setTimeout(() => {
                formToSubmit.submit();
            }, 2000);
        }

        function showLogoutPopup() {
            document.getElementById('logoutPopup').style.display = 'flex';
        }

        function closeLogoutPopup() {
            document.getElementById('logoutPopup').style.display = 'none';
        }
    </script>

</body>
</html>