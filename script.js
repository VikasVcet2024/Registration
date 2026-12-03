$(function(){
  function fail(el,msg){ el.addClass('invalid'); el.nextAll('.err').first().text(msg); return false; }
  $('#regForm').on('submit',function(e){
    var ok=true; $('.err').text(''); $('.invalid').removeClass('invalid');
    var n=$('#name'),m=$('#email'),p=$('#phone'),d=$('#dob'),c=$('#course'),a=$('#address');
    if(!/^[A-Za-z .]{3,}$/.test(n.val().trim())) ok=fail(n,'Enter a valid name (letters only).');
    if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(m.val())) ok=fail(m,'Enter a valid email.');
    if(!/^[6-9]\d{9}$/.test(p.val())) ok=fail(p,'Enter a 10-digit mobile number.');
    if(!d.val()) ok=fail(d,'Select your date of birth.');
    if(!$('input[name=gender]:checked').length){ $('input[name=gender]').last().parent().nextAll('.err').first().text('Select a gender.'); ok=false; }
    if(!c.val()) ok=fail(c,'Select a course.');
    if(a.val().trim().length<5) ok=fail(a,'Enter your address.');
    if(!ok) e.preventDefault();
  });
  $('#regForm input,#regForm select,#regForm textarea').on('input change',function(){ $(this).removeClass('invalid'); });
});
