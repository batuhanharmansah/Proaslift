<section class="section cta" id="demo-form">
    <div class="container">
        <div class="cta-inner">
            <div>
                <h2>{{ $ctaTitle ?? 'Asansör Bakım İşinizi Dijitalleştirmeye Hazır Mısınız?' }}</h2>
                <p>{{ $ctaText ?? 'Kağıt işlerine veda edin, ProAsLift ile operasyonunuzu bugünden modernize edin. Uzmanlarımız sistemi 15 dakikada anlatsın.' }}</p>
                <div style="margin-top: 1.5rem; display: flex; flex-wrap: wrap; gap: 0.75rem;">
                    <a href="tel:+905448946894" class="btn btn-secondary">📞 0544 894 68 94</a>
                    <a href="https://wa.me/905448946894?text=Merhaba%2C%20ProAsLift%20sistemi%20hakk%C4%B1nda%20demo%20talep%20etmek%20istiyorum." target="_blank" rel="noopener" class="btn btn-secondary">WhatsApp ile Yazın</a>
                </div>
            </div>
            <form class="lead-form" id="lead-form">
                <h3>Ücretsiz Demo Talep Et</h3>
                <div class="field">
                    <label for="lead-company">Firma Adı</label>
                    <input type="text" id="lead-company" required placeholder="Örn: Yılmaz Asansör">
                </div>
                <div class="field">
                    <label for="lead-name">Yetkili Ad Soyad</label>
                    <input type="text" id="lead-name" required placeholder="Adınız Soyadınız">
                </div>
                <div class="field">
                    <label for="lead-phone">Telefon Numarası</label>
                    <input type="tel" id="lead-phone" required placeholder="05XX XXX XX XX">
                </div>
                <div class="field">
                    <label for="lead-count">Yönetilen Yaklaşık Asansör Sayısı</label>
                    <select id="lead-count">
                        <option value="1-10">1-10</option>
                        <option value="11-50">11-50</option>
                        <option value="51-150">51-150</option>
                        <option value="150+">150+</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-large">Hemen Ücretsiz Demo Talep Et</button>
            </form>
        </div>
    </div>
</section>
