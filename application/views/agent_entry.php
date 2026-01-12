<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Agent Entry</title>
</head>
<body class="p-3">
  <div class="container">
    <h3>Agent — Add Person</h3>
    <form id="agentForm" method="post" action="<?php echo site_url('agent/submit'); ?>">
      <input type="hidden" name="family_id" value="<?php echo htmlspecialchars($family_id); ?>">
      <div class="form-group">
        <label>Full name (English)</label>
        <input name="full_name_en" class="form-control" id="fullName">
      </div>
      <div class="form-group">
        <label>Display name (local)</label>
        <input name="display_name_local" class="form-control">
      </div>
      <div class="form-row">
        <div class="form-group col-md-4">
          <label>Gender</label>
          <select name="gender" class="form-control">
            <option value="">Select</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
          </select>
        </div>
        <div class="form-group col-md-4">
          <label>Generation</label>
          <input name="generation" class="form-control" type="number">
        </div>
        <div class="form-group col-md-4">
          <label>Birth year</label>
          <input name="birth_year" class="form-control" type="number">
        </div>
      </div>
      <div class="form-group">
        <label>Notes</label>
        <textarea name="notes" class="form-control"></textarea>
      </div>

      <div class="mb-3">
        <button id="startRec" type="button" class="btn btn-outline-primary">Start Recording (Hindi/English)</button>
        <small class="text-muted ml-2">Uses browser Web Speech API where available.</small>
      </div>

      <div class="form-group">
        <label>Transcribed text (edit if needed)</label>
        <textarea id="transcript" name="transcript" class="form-control" rows="3"></textarea>
      </div>

      <button class="btn btn-primary" type="submit">Save</button>
    </form>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    const startBtn = document.getElementById('startRec');
    const transcriptEl = document.getElementById('transcript');
    let recognition;
    if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
      const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
      recognition = new SpeechRecognition();
      recognition.lang = 'hi-IN'; // default Hindi; agent may switch device locale
      recognition.interimResults = true;
      recognition.onresult = function(event) {
        let interim = '';
        let final = '';
        for (let i=0;i<event.results.length;i++){
          const res = event.results[i];
          if (res.isFinal) final += res[0].transcript + ' ';
          else interim += res[0].transcript;
        }
        transcriptEl.value = final + interim;
        $('#fullName').val(transcriptEl.value.split('\n')[0] || transcriptEl.value);
      };
      recognition.onerror = function(e){ console.warn('Speech error', e); };
    } else {
      startBtn.disabled = true;
      startBtn.innerText = 'Recording not supported';
    }

    startBtn && startBtn.addEventListener('click', function(){
      if (!recognition) return;
      try {
        recognition.start();
      } catch(e) { recognition.stop(); recognition.start(); }
    });
  </script>
</body>
</html>
