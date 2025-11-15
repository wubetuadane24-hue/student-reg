// script.js
document.addEventListener('DOMContentLoaded', function() {
  // mobile nav toggle
  const toggle = document.getElementById('mobileToggle');
  const nav = document.getElementById('navLinks');
  if(toggle){
    toggle.addEventListener('click', () => {
      if(nav.style.display === 'flex') nav.style.display = '';
      else nav.style.display = 'flex';
    });
  }

  // client side validation example for register form
  const regForm = document.getElementById('regForm');
  if(regForm){
    regForm.addEventListener('submit', function(e){
      const fname = document.getElementById('first_name').value.trim();
      const lname = document.getElementById('last_name').value.trim();
      const sid = document.getElementById('student_id').value.trim();
      const regDate = document.getElementById('reg_date').value;
      if(!fname || !lname || !sid){
        e.preventDefault();
        alert('Please fill required fields: Student ID, First and Last name.');
        return false;
      }
      // client-side date check (safety, server also checks)
      const minDate = document.getElementById('reg_date').min;
      const maxDate = document.getElementById('reg_date').max;
      if(regDate < minDate || regDate > maxDate){
        e.preventDefault();
        alert('Registration date is out of allowed range.');
        return false;
      }
    });
  }
});
