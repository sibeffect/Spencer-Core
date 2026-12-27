<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Sibeffect\SpencerCore\Mail\ContactMail;
use Sibeffect\SpencerCore\SpencerCoreServiceProvider;

beforeEach(function () {
    config()->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
    config()->set('mail.from.address', 'site@example.com');
    Mail::fake();
});

it('sends the message to the address configured in the env', function () {
    $this->from('/page')->post(route('spencer-core.contact'), [
        'last_name' => 'Durand',
        'first_name' => 'Marie',
        'email' => 'marie@example.com',
        'phone' => '+590 690 12 34 56',
        'subject' => 'Support',
        'message' => 'Bonjour',
    ])->assertRedirect('/page')->assertSessionHas('spencer-core.contact.sent');

    Mail::assertSent(ContactMail::class, fn (ContactMail $mail) => $mail->hasTo('site@example.com')
        && $mail->hasReplyTo('marie@example.com')
        && $mail->hasSubject('Support - Marie Durand'));
});

it('rejects invalid data', function () {
    $this->post(route('spencer-core.contact'), ['email' => 'invalid', 'phone' => 'invalid'])
        ->assertSessionHasErrors(['last_name', 'first_name', 'email', 'phone', 'subject', 'message']);

    Mail::assertNothingSent();
});

it('escapes the message in the email', function () {
    expect((new ContactMail('Durand', 'Marie', 'marie@example.com', '0690123456', 'Support', "<b>Salut</b>\nMarie"))->render())
        ->toContain('&lt;b&gt;Salut&lt;/b&gt;<br')
        ->not->toContain('<b>');
});

it('renders the form', function () {
    Route::get('/page', fn () => Blade::render('<x-spencer-core::contact-form class="my-form" />'))->middleware('web');

    $this->get('/page')->assertOk()
        ->assertSee('class="my-form"', false)
        ->assertSee('<option value="Support"', false)
        ->assertSee(route('spencer-core.contact'), false);
});

it('publishes the form with the views tag', function () {
    expect(ServiceProvider::pathsToPublish(SpencerCoreServiceProvider::class, 'spencer-core-views'))
        ->toContain(base_path('resources/views/vendor/spencer-core'));
});
