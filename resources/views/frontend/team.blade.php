@extends('layouts.app')

@section('content')

  <!-- PAGE HERO -->
  <section class="page-hero" style="--hero-bg-desktop:url({{ asset('assets/images/meet-hero.webp') }}); --hero-bg-mobile:url({{ asset('assets/images/meet-hero-mobile.webp') }})">
    <div class="page-hero-inner">
      <h1 class="page-hero-title">{{ $post->post_heading ?? 'Meet the Experts Behind Your Smile' }}</h1>
      <p class="page-hero-subtitle">{{ $post->post_subheading ?? 'A passionate team of experienced dental professionals dedicated to delivering personalized care, advanced treatment, and a comfortable patient experience at every step.' }}</p>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ site_url('/') }}">Home</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <a href="{{ site_url('about-us') }}">About Us</a>
        <svg viewBox="0 0 16 16" fill="none"><path d="M6 4l4 4-4 4" stroke="currentColor" stroke-width="1.5"/></svg>
        <span class="current">{{ $post->post_title ?? 'Meet our team' }}</span>
      </nav>
    </div>
  </section>

  {{--
    The team roster below is a structured grid of ~15 people (photo, role tag,
    name, short bio) — a shape the Posts/PostDetail schema doesn't model (there
    is no separate "team member" table, only individual Post rows per doctor,
    e.g. dr-nikita-agarwal via the doctor-profile template). It stays literal
    static chrome here, matching the source design; each doctor's own detail
    page is what becomes data-driven once imported from WordPress.
  --}}

  <!-- SPECIALISTS -->
  <section class="features team-main">
    <div class="team-section-title">
      <h2>Meet Our Doctors</h2>
      <p>Meet the skilled professionals who bring together expertise, innovation, and compassionate care to deliver exceptional dental experiences.</p>
    </div>
    <div class="team-grid">
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/nikita-agarwal.jpg') }}" alt="Dr. Nikita Agarwal"></div>
        <div><p class="role-tag">M.D.S Prosthodontics and Oral Implantology</p><h3>Dr. Nikita Agarwal</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/aayushma-dhoju.jpg') }}" alt="Dr. Aayushma Dhoju"></div>
        <div><p class="role-tag">M.D.S Prosthodontics and Oral Implantology</p><h3>Dr. Aayushma Dhoju</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/swechhya-thapaliya.jpg') }}" alt="Dr. Swechhya Thapaliya"></div>
        <div><p class="role-tag">BDS General Dental Practitioner</p><h3>Dr. Swechhya Thapaliya</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/raksha-shah.jpg') }}" alt="Dr. Raksha Shah"></div>
        <div><p class="role-tag">BDS General Dental Practitioner</p><h3>Dr. Raksha Shah</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/rohisha-prajapati.jpg') }}" alt="Dr. Rohisha Prajapati"></div>
        <div><p class="role-tag">M.D.S Periodontics</p><h3>Dr. Rohisha Prajapati</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/neha-dhakal.jpg') }}" alt="Dr. Neha Dhakal"></div>
        <div><p class="role-tag">M.D.S Pedodontics</p><h3>Dr. Neha Dhakal</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/sanjay-ranjit.jpg') }}" alt="Dr. Sanjay Ranjit"></div>
        <div><p class="role-tag">Conservative Dentistry and Endodontics</p><h3>Dr. Sanjay Ranjit</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/aaditya-mallik.jpg') }}" alt="Dr. Aaditya Mallik"></div>
        <div><p class="role-tag">M.D.S Braces and Alignment Specialist</p><h3>Dr. Aaditya Mallik</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/bidhya-lamichhane.jpg') }}" alt="Ms. Bidhya Lamichhane"></div>
        <div><p class="role-tag">Account Officer</p><h3>Ms Bidhya Lamichhane</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/abhisekh-pokharel.jpg') }}" alt="Abhisekh Pokharel"></div>
        <div><p class="role-tag">Radiographer</p><h3>Abhisekh Pokharel</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/manju-shrestha.jpg') }}" alt="Manju Shrestha"></div>
        <div><p class="role-tag">CAD/CAM Designer</p><h3>Manju Shrestha</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/amrita-shrestha.jpg') }}" alt="Amrita Shrestha"></div>
        <div><p class="role-tag">Dental Lab (Ceramist)</p><h3>Amrita Shrestha</h3><p class="bio">M.D.S Oral and Maxillofacial Surgery Manipal College of Dental Sciences, Mangalore.</p></div>
      </article>
    </div>
  </section>

  <!-- SUPPORT TEAM -->
  <section class="tech-heading features-light">
    <div class="team-section-title">
      <h2>Meet Our Other Team Members</h2>
      <p>Meet the skilled professionals who bring together expertise, innovation, and compassionate care to deliver exceptional dental experiences.</p>
    </div>
    <div class="team-grid">
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/rama-chaulagain.jpg') }}" alt="Rama Chaulagain"></div>
        <div><p class="role-tag">House Keeping</p><h3>Rama Chaulagain</h3><p class="bio">Dedicated to keeping every corner of the clinic spotless and welcoming.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/sanjita-neupane.jpg') }}" alt="Sanjita Neupane"></div>
        <div><p class="role-tag">Receptionist cum Cashier</p><h3>Sanjita Neupane</h3><p class="bio">Often the first friendly face you meet, and the last one before you leave.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/ishowri-oli.jpg') }}" alt="Ishowri Oli"></div>
        <div><p class="role-tag">Chairside Assistant</p><h3>Ishowri Oli</h3><p class="bio">Supports every procedure with precision, calm, and attention to detail.</p></div>
      </article>
      <article class="team-card">
        <div class="photo"><img src="{{ asset('assets/images/team/salina-katuwal.jpg') }}" alt="Salina Katuwal"></div>
        <div><p class="role-tag">Lab Technician</p><h3>Salina Katuwal</h3><p class="bio">Behind-the-scenes precision that ensures every restoration fits perfectly.</p></div>
      </article>
    </div>
  </section>

  <!-- READY TO MEET / ENQUIRY -->
  <section class="contact" id="contact">
    <div class="contact-grid">
      <div class="contact-info">
        <div>
          <h2 class="heading-md">Ready to Meet Our Experts?</h2>
          <p class="lead">Book a consultation with our team and discover personalized dental care tailored to your needs.</p>
        </div>
        <div class="contact-detail">
          <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.4"/><path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.4"/></svg>
          <div>
            <h3>Hours</h3>
            <p>10:00 AM until 7:00 PM</p>
          </div>
        </div>
        @include('frontend.partials.clinic-locations')
      </div>

      @include('frontend.partials.enquiry-form', ['idPrefix' => 'team', 'dark' => true])
    </div>
  </section>

  <!-- WHY CHOOSE US -->
  <section class="features" id="about">
    <h2>Expert Dentistry, Designed Around You</h2>
    <div class="features-grid">
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-1.webp') }}" alt="digital dentistry icon" width="80" height="80">
        <h3>Precision-Led Digital Dentistry</h3>
        <p>Digitally planned. Precisely executed.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-2.webp') }}" alt="healthy tooth icon" width="80" height="80">
        <h3>Experts in Complex Dental Care</h3>
        <p>Advanced cases. Expertly handled.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-3.webp') }}" alt="dental health and safety commitment icon" width="80" height="80">
        <h3>Personalised, Minimal Intervention Approach</h3>
        <p>Tailored care. Minimally invasive.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-4.webp') }}" alt="Globe with tooth icon" width="80" height="80">
        <h3>International Standards, Right Here in Nepal</h3>
        <p>Global standards. Local expertise.</p>
      </div>
      <div class="feature-item">
        <img src="{{ asset('assets/images/expert-5.webp') }}" alt="Tooth with heart icon showing patient-centric approach" width="80" height="80">
        <h3>Comfort-First, Patient-Centric Experience</h3>
        <p>Calm, seamless patient experience.</p>
      </div>
    </div>
  </section>


@endsection
