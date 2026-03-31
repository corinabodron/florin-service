<section class="programare" id="programare">
    <div class="container">
        <div class="programare__layout">
            <div class="programare__intro">
                <p class="section__label">Rapid & Simplu</p>
                <h2 class="programare__title">Programează-te pe WhatsApp</h2>
                <p class="programare__desc">Completează formularul și îți trimitem mesajul direct pe WhatsApp. Te contactăm în cel mai scurt timp pentru confirmare.</p>
                <div class="programare__cues">
                    <div class="programare__cue">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Răspuns rapid, fără așteptare</span>
                    </div>
                    <div class="programare__cue">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Alegi ziua și ora care ți se potrivește</span>
                    </div>
                    <div class="programare__cue">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Fără costuri ascunse, fără surprize</span>
                    </div>
                </div>
            </div>
            <div class="programare__form-wrap">
                <form class="programare__form" id="programareForm" novalidate>
                    <div class="form__row">
                        <div class="form__group">
                            <label class="form__label" for="p-nume">Nume</label>
                            <input class="form__input" type="text" id="p-nume" name="nume" placeholder="Ion Popescu" required>
                        </div>
                        <div class="form__group">
                            <label class="form__label" for="p-tel">Telefon</label>
                            <input class="form__input" type="tel" id="p-tel" name="telefon" placeholder="07xx xxx xxx" required>
                        </div>
                    </div>
                    <div class="form__group">
                        <label class="form__label" for="p-serviciu">Serviciu dorit</label>
                        <select class="form__select" id="p-serviciu" name="serviciu" required>
                            <option value="" disabled selected>Alege serviciul</option>
                            <option>ITP</option>
                            <option>Schimb ulei & filtre</option>
                            <option>Frânare (plăcuțe, discuri)</option>
                            <option>Distribuție</option>
                            <option>Suspensie</option>
                            <option>Diagnoză electronică</option>
                            <option>Sistem răcire</option>
                            <option>Climatizare & AC</option>
                            <option>Mecanică generală</option>
                            <option>Altul</option>
                        </select>
                    </div>
                    <div class="form__group">
                        <label class="form__label" for="p-mesaj">Mesaj (opțional)</label>
                        <textarea class="form__textarea" id="p-mesaj" name="mesaj" rows="4" placeholder="Descrie pe scurt problema sau data preferată..."></textarea>
                    </div>
                    <button type="submit" class="form__btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.124.558 4.115 1.533 5.845L.057 23.547a.5.5 0 0 0 .608.608l5.702-1.476A11.943 11.943 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.894a9.874 9.874 0 0 1-5.031-1.378l-.36-.214-3.733.966.99-3.636-.235-.374A9.865 9.865 0 0 1 2.106 12C2.106 6.533 6.533 2.106 12 2.106S21.894 6.533 21.894 12 17.467 21.894 12 21.894z"/></svg>
                        Trimite pe WhatsApp
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
