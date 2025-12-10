<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Profile</title>
  @vite(['resources/css/style.css','resources/js/script.js','resources/js/fixes.js'])
  <style>
    .profile-card{max-width:1000px;margin:30px auto;background:var(--glass-bg);border:1px solid var(--glass-border);border-radius:24px;backdrop-filter:blur(20px);box-shadow:0 8px 32px var(--shadow);padding:30px}
    .profile-avatar{width:300px;height:300px;border-radius:24px;overflow:hidden;border:3px solid var(--glass-border);background:#fff;margin:0 auto}
    .profile-avatar img{width:100%;height:100%;object-fit:cover}
    .upload-actions{display:flex;gap:10px;justify-content:center;margin-top:15px}
    .gallery{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;margin-top:30px}
    .gallery .certification-item{padding:16px}
  </style>
  </head>
<body>
  <div class="container">
    <div class="profile-card">
      <h3>Your Profile</h3>
      <div class="profile-avatar">
        <img src="{{ url('/profile/photo') }}" alt="Profile photo" loading="lazy" decoding="async">
      </div>
      <form id="photoUploadForm" action="{{ route('profile.photo.upload') }}" method="post" enctype="multipart/form-data" class="upload-actions">
        @csrf
        <input type="file" name="photo" accept="image/jpeg,image/png" required>
        <button type="submit" class="btn">Upload Photo</button>
      </form>
    </div>

    <section id="certifications" class="profile-card">
      <h3>Your Certificates</h3>
      <div class="gallery certifications">
        @foreach($items as $it)
          <div class="certification-item">
            @if(in_array($it->ext, ['png','jpg','jpeg','webp','gif']))
              <img class="cert-image" src="{{ url('/certificates/'.$it->name.'.'.$it->ext) }}" alt="{{ $it->name }}" loading="lazy" decoding="async">
            @else
              <a class="btn" href="{{ url('/certificates/'.$it->name.'.'.$it->ext) }}">Download {{ strtoupper($it->ext) }}</a>
            @endif
            <div class="cert-content">
              <h4>{{ $it->name }}</h4>
              <p class="cert-issuer">{{ $it->category }}</p>
              <p class="cert-date">{{ \Carbon\Carbon::createFromTimestamp($it->mtime)->toFormattedDateString() }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </section>
  </div>

  <script>
  document.getElementById('photoUploadForm')?.addEventListener('submit', async function(e){
    e.preventDefault();
    const form = e.target;
    const fd = new FormData(form);
    const btn = form.querySelector('button');
    btn.disabled = true; btn.textContent = 'Uploading...';
    try {
      const res = await fetch(form.action, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } });
      const json = await res.json();
      if (!res.ok || !json.ok) throw new Error('Upload failed');
      document.querySelector('.profile-avatar img').src = json.path + '?t=' + Date.now();
    } catch (err) { alert('Upload failed'); }
    finally { btn.disabled = false; btn.textContent = 'Upload Photo'; }
  });
  </script>
</body>
</html>
