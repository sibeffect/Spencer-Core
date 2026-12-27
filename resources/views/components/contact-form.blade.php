<form method="POST" action="{{ route('spencer-core.contact') }}" {{ $attributes }}>
    @csrf

    @if (session('spencer-core.contact.sent'))
        <p role="status">Votre message a bien été envoyé.</p>
    @endif

    <div>
        <label for="contact-last-name">Nom</label>
        <input id="contact-last-name" type="text" name="last_name" value="{{ old('last_name') }}" maxlength="255" autocomplete="family-name" required>
        @error('last_name') <p role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="contact-first-name">Prénom</label>
        <input id="contact-first-name" type="text" name="first_name" value="{{ old('first_name') }}" maxlength="255" autocomplete="given-name" required>
        @error('first_name') <p role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="contact-email">Email</label>
        <input id="contact-email" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
        @error('email') <p role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="contact-phone">Téléphone</label>
        <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" required>
        @error('phone') <p role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="contact-subject">Sujet</label>
        <select id="contact-subject" name="subject" required>
            <option value="">Choisissez un sujet</option>
            <option value="Demande d'information" @selected(old('subject') === 'Demande d\'information')>Demande d'information</option>
            <option value="Demande de devis" @selected(old('subject') === 'Demande de devis')>Demande de devis</option>
            <option value="Support" @selected(old('subject') === 'Support')>Support</option>
            <option value="Autre" @selected(old('subject') === 'Autre')>Autre</option>
        </select>
        @error('subject') <p role="alert">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="contact-message">Message</label>
        <textarea id="contact-message" name="message" rows="6" maxlength="5000" required>{{ old('message') }}</textarea>
        @error('message') <p role="alert">{{ $message }}</p> @enderror
    </div>

    <button type="submit">Envoyer</button>
</form>
