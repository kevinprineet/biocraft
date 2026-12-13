$(function () {
  // Confirm before delete
  $(document).on('submit', 'form[data-confirm]', function () {
    return confirm($(this).data('confirm'));
  });

  const $f = $('#bioForm');
  if (!$f.length) return;

  const $p = $('#preview');
  const oldPhoto = $p.data('photo') || '';
  let newPhoto = '';

  const esc = s => $('<div>').text(s || '').html();
  const nl  = s => esc(s).replace(/\n/g, '<br>');
  const val = n => ($f.find('[name="' + n + '"]').val() || '').trim();
  const photoSrc = () => newPhoto || ($('#remove_photo').is(':checked') ? '' : oldPhoto);

  // Read dynamic rows into objects
  function rows(box, keys) {
    return $(box).children('[data-row]').map(function () {
      const o = {};
      $(this).find('input,textarea').each(function (i) { o[keys[i]] = $(this).val().trim(); });
      return o;
    }).get().filter(o => Object.values(o).some(v => v));
  }

  const sec = (t, body) => body ? '<section><h2>' + t + '</h2>' + body + '</section>' : '';

  function render() {
    const edu = rows('#edu-rows', ['degree', 'inst', 'year', 'score']);
    const prj = rows('#proj-rows', ['title', 'tech', 'desc']);
    const skills = val('skills').split(/[,\n]/).map(s => s.trim()).filter(Boolean);
    const src = photoSrc();

    $('#fsOut').text(val('font_size') + 'px');
    $p.attr('class', 'paper tpl-' + val('template')).css({
      fontFamily: val('font'), fontSize: val('font_size') + 'px',
      color: val('text_color'), background: val('bg_color'), textAlign: val('align')
    });

    let dob = '';
    if (val('dob')) dob = new Date(val('dob') + 'T00:00:00')
      .toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    const meta = [dob, val('gender'), val('phone'), val('email')].filter(Boolean).map(esc).join(' · ');

    let h = '<header>' + (src ? '<img class="ph" src="' + esc(src) + '" alt="">' : '') +
            '<div><h1>' + esc(val('full_name') || 'Your Name') + '</h1>' +
            (meta ? '<p class="sub">' + meta + '</p>' : '') +
            (val('address') ? '<p class="sub">' + nl(val('address')) + '</p>' : '') + '</div></header>';

    h += sec('Career Objective', val('objective') ? '<p>' + nl(val('objective')) + '</p>' : '');
    h += sec('Education', edu.map(e =>
      '<p><b>' + esc(e.degree) + '</b>' + (e.inst ? ', ' + esc(e.inst) : '') +
      (e.year ? ' (' + esc(e.year) + ')' : '') + (e.score ? ' · ' + esc(e.score) : '') + '</p>').join(''));
    h += sec('Technical Skills', skills.map(s => '<span class="pill">' + esc(s) + '</span>').join(''));
    h += sec('Projects', prj.map(p =>
      '<p><b>' + esc(p.title) + '</b>' + (p.tech ? ' <i>(' + esc(p.tech) + ')</i>' : '') +
      (p.desc ? '<br>' + nl(p.desc) : '') + '</p>').join(''));
    h += sec('Achievements', val('achievements') ? '<p>' + nl(val('achievements')) + '</p>' : '');
    h += sec('Hobbies', val('hobbies') ? '<p>' + nl(val('hobbies')) + '</p>' : '');
    $p.html(h);

    // Completeness (same 13 items as the dashboard)
    let n = ['full_name', 'dob', 'gender', 'phone', 'email', 'address', 'objective', 'skills', 'achievements', 'hobbies']
      .filter(k => val(k)).length;
    if (edu.length) n++;
    if (prj.length) n++;
    if (src) n++;
    const pct = Math.round(n / 13 * 100);
    $('#cbar').css('width', pct + '%');
    $('#cpct').text(pct + '%');
  }

  // Live updates
  $f.on('input change', render);

  // Add / remove dynamic rows
  $f.on('click', '[data-add]', function () {
    const t = $(this).data('add'), $box = $('#' + t + '-rows');
    if ($box.children().length >= 10) return alert('Maximum 10 entries.');
    $box.append($('#tpl-' + t).html());
    render();
  });
  $f.on('click', '[data-remove]', function () {
    $(this).closest('[data-row]').remove();
    render();
  });

  // Photo preview
  $('#photo').on('change', function () {
    const file = this.files[0];
    if (!file) { newPhoto = ''; return render(); }
    if (!/^image\/(jpeg|png)$/.test(file.type) || file.size > 2 * 1024 * 1024) {
      alert('Choose a JPG or PNG under 2 MB.');
      this.value = ''; newPhoto = '';
    } else {
      newPhoto = URL.createObjectURL(file);
    }
    render();
  });

  // CGPA calculator (credit-weighted)
  $('#cgpaBtn').on('click', function () {
    const parts = $('#cgpaIn').val().split(',').map(s => s.trim()).filter(Boolean);
    let sum = 0, w = 0, ok = parts.length > 0;
    parts.forEach(p => {
      const [g, c] = p.split(':');
      const gv = parseFloat(g), cv = c === undefined ? 1 : parseFloat(c);
      if (isNaN(gv) || gv < 0 || gv > 10 || isNaN(cv) || cv <= 0) ok = false;
      else { sum += gv * cv; w += cv; }
    });
    if (!ok) {
      $('#cgpaOut').text('Check the format, for example: 8.5:24, 9.1:22');
      $('#cgpaUse').hide();
      return;
    }
    const r = (sum / w).toFixed(2);
    $('#cgpaOut').text('Your CGPA: ' + r);
    $('#cgpaUse').data('val', r).show();
  });

  $('#cgpaUse').on('click', function () {
    if (!$('#edu-rows [data-row]').length) $('[data-add="edu"]').click();
    $('#edu-rows [name="edu_score[]"]').first().val($(this).data('val') + ' CGPA');
    render();
  });

  render();
});