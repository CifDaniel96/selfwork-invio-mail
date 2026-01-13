<x-layout>
  <section class="hero-imgwrap">
  <img class="hero-img" src="/media/hero-prenota.jpg" alt="Hero">
  
  <h1 class="hero-title-reserve mx-auto my-5">Prenota il tuo tavolo compilando il form qui sotto</h1>
  
  <p class="hero-subtitle-reserve mx-auto mb-5">Ogni piatto è un ricordo, ogni prenotazione un momento da condividere.
  </p>
  <div class="hero-form mb-5">
    <form class="p-4 rounded hero-form-box" style="max-width:520px; width:100%;" method="POST" action="{{route('contact')}}">
      @csrf
      <div class="mb-3">
        <label for="username" class="form-label">Inserisci il tuo nome e cognome</label>
        <input type="text" class="form-control" id="username" placeholder="Mario Rossi" name="username">
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Inserisci il tuo indirizzo email</label>
        <input type="email" class="form-control" id="email" placeholder="mario.rossi@example.com" name="email">
      </div>
      <div class="mb-3">
        <label for="message" class="form-label">Messaggio</label>
        <textarea class="form-control" id="message" rows="3" name="message"></textarea>
      </div>

      <button class="btn btn-dark w-100">Prenota</button>
    </form>
  </div>
</section>

</x-layout>