<footer class="footer">
    <div class="footer__inner">
        <p class="footer__hakcipta">Hak Cipta ©2026 Ensiklopedia Kebudayaan Sumbawa</p>

        <form class="footer__form" method="POST" action="{{ url('/komentar') }}">
            @csrf
            <input class="footer__input" type="text" name="isi" maxlength="500"
                   placeholder="masukan/komentar" autocomplete="off" required>
            <button class="footer__kirim" type="submit">kirim</button>
        </form>

        @if (session('komentar_ok'))
            <p class="footer__pesan">{{ session('komentar_ok') }}</p>
        @endif
    </div>
</footer>
