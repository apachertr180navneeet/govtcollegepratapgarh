/**
 * GOVERNMENT PG COLLEGE, PRATAPGARH — OFFICIAL JAVASCRIPT
 * Technology: Pure Vanilla JavaScript (ES6+)
 * Modules: Navigation, Scroll Observer, Lightbox, Filter, Form Validation, A11y Controls
 */

document.addEventListener('DOMContentLoaded', () => {
  'use strict';

  // -------------------------------------------------------------------------
  // 1. Dynamic Copyright Year
  // -------------------------------------------------------------------------
  const yearElements = document.querySelectorAll('.js-current-year');
  const currentYear = new Date().getFullYear();
  yearElements.forEach(el => {
    el.textContent = currentYear;
  });

  // -------------------------------------------------------------------------
  // 2. Sticky Header with Scroll Detection
  // -------------------------------------------------------------------------
  const siteHeader = document.querySelector('.site-header');
  const backToTopBtn = document.querySelector('.js-back-to-top');

  const handleScroll = () => {
    const scrollY = window.scrollY || document.documentElement.scrollTop;
    
    // Sticky header shadow
    if (siteHeader) {
      if (scrollY > 40) {
        siteHeader.classList.add('is-sticky');
      } else {
        siteHeader.classList.remove('is-sticky');
      }
    }

    // Back to top button visibility
    if (backToTopBtn) {
      if (scrollY > 350) {
        backToTopBtn.classList.add('is-visible');
      } else {
        backToTopBtn.classList.remove('is-visible');
      }
    }
  };

  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll(); // Initial check

  if (backToTopBtn) {
    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  // -------------------------------------------------------------------------
  // 3. Accessible Mobile Navigation
  // -------------------------------------------------------------------------
  const mobileToggle = document.querySelector('.js-mobile-toggle');
  const mainNav = document.querySelector('.js-main-nav');
  const drawerOverlay = document.querySelector('.js-drawer-overlay');
  const navLinks = document.querySelectorAll('.nav-link');

  const openMobileNav = () => {
    if (!mainNav || !mobileToggle) return;
    mainNav.classList.add('is-open');
    mobileToggle.classList.add('is-active');
    mobileToggle.setAttribute('aria-expanded', 'true');
    if (drawerOverlay) drawerOverlay.classList.add('is-open');
    document.body.style.overflow = 'hidden';
  };

  const closeMobileNav = () => {
    if (!mainNav || !mobileToggle) return;
    mainNav.classList.remove('is-open');
    mobileToggle.classList.remove('is-active');
    mobileToggle.setAttribute('aria-expanded', 'false');
    if (drawerOverlay) drawerOverlay.classList.remove('is-open');
    document.body.style.overflow = '';
  };

  if (mobileToggle) {
    mobileToggle.addEventListener('click', () => {
      const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
      if (isExpanded) {
        closeMobileNav();
      } else {
        openMobileNav();
      }
    });
  }

  if (drawerOverlay) {
    drawerOverlay.addEventListener('click', closeMobileNav);
  }

  // Close when navigation item is clicked
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      if (window.innerWidth <= 768) {
        closeMobileNav();
      }
    });
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeMobileNav();
      closeLightbox();
    }
  });

  // -------------------------------------------------------------------------
  // 4. Scroll Reveal via IntersectionObserver
  // -------------------------------------------------------------------------
  const animatedElements = document.querySelectorAll('.animate-on-scroll');
  
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          obs.unobserve(entry.target);
        }
      });
    }, {
      root: null,
      threshold: 0.12,
      rootMargin: '0px 0px -40px 0px'
    });

    animatedElements.forEach(el => observer.observe(el));
  } else {
    // Fallback: reveal all immediately if observer is unsupported or reduced motion is preferred
    animatedElements.forEach(el => el.classList.add('is-revealed'));
  }

  // -------------------------------------------------------------------------
  // 5. Accessible Vanilla Lightbox Modal
  // -------------------------------------------------------------------------
  const galleryItems = document.querySelectorAll('.js-gallery-item');
  const lightboxModal = document.querySelector('.js-lightbox-modal');
  const lightboxImg = document.querySelector('.js-lightbox-image');
  const lightboxCaption = document.querySelector('.js-lightbox-caption');
  const lightboxClose = document.querySelector('.js-lightbox-close');
  const lightboxPrev = document.querySelector('.js-lightbox-prev');
  const lightboxNext = document.querySelector('.js-lightbox-next');

  let currentGalleryIndex = 0;
  const galleryData = [];

  galleryItems.forEach((item, index) => {
    const img = item.querySelector('img');
    const title = item.dataset.title || (img ? img.alt : `Campus Image ${index + 1}`);
    const fullSrc = item.dataset.full || (img ? img.src : '');

    galleryData.push({ src: fullSrc, title: title });

    item.addEventListener('click', (e) => {
      e.preventDefault();
      openLightbox(index);
    });

    item.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openLightbox(index);
      }
    });
  });

  function openLightbox(index) {
    if (!lightboxModal || !galleryData.length) return;
    currentGalleryIndex = index;
    updateLightboxContent();
    lightboxModal.classList.add('is-active');
    lightboxModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (lightboxClose) lightboxClose.focus();
  }

  function closeLightbox() {
    if (!lightboxModal) return;
    lightboxModal.classList.remove('is-active');
    lightboxModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  function updateLightboxContent() {
    const data = galleryData[currentGalleryIndex];
    if (lightboxImg && data) {
      lightboxImg.src = data.src;
      lightboxImg.alt = data.title;
    }
    if (lightboxCaption && data) {
      lightboxCaption.textContent = data.title;
    }
  }

  function showNextImage() {
    currentGalleryIndex = (currentGalleryIndex + 1) % galleryData.length;
    updateLightboxContent();
  }

  function showPrevImage() {
    currentGalleryIndex = (currentGalleryIndex - 1 + galleryData.length) % galleryData.length;
    updateLightboxContent();
  }

  if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
  if (lightboxNext) lightboxNext.addEventListener('click', showNextImage);
  if (lightboxPrev) lightboxPrev.addEventListener('click', showPrevImage);

  if (lightboxModal) {
    lightboxModal.addEventListener('click', (e) => {
      if (e.target === lightboxModal) closeLightbox();
    });

    document.addEventListener('keydown', (e) => {
      if (!lightboxModal.classList.contains('is-active')) return;
      if (e.key === 'ArrowRight') showNextImage();
      if (e.key === 'ArrowLeft') showPrevImage();
    });
  }

  // -------------------------------------------------------------------------
  // 6. Courses Filtering (courses.html)
  // -------------------------------------------------------------------------
  const filterBtns = document.querySelectorAll('.js-filter-btn');
  const courseCards = document.querySelectorAll('.js-course-card');

  if (filterBtns.length > 0 && courseCards.length > 0) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // Toggle active button state
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filterValue = btn.dataset.filter;

        courseCards.forEach(card => {
          const category = card.dataset.category;
          const level = card.dataset.level;

          if (filterValue === 'all' || category === filterValue || level === filterValue) {
            card.style.display = 'flex';
            setTimeout(() => {
              card.style.opacity = '1';
              card.style.transform = 'translateY(0)';
            }, 20);
          } else {
            card.style.opacity = '0';
            card.style.transform = 'translateY(10px)';
            setTimeout(() => {
              card.style.display = 'none';
            }, 250);
          }
        });
      });
    });
  }

  // -------------------------------------------------------------------------
  // 7. Contact Form Accessible Validation (contact.html)
  // -------------------------------------------------------------------------
  const contactForm = document.getElementById('contactForm');
  const formSuccessAlert = document.getElementById('formSuccessAlert');

  if (contactForm) {
    const fields = {
      fullName: {
        el: document.getElementById('fullName'),
        errorEl: document.getElementById('fullNameError'),
        validate: (val) => {
          if (!val.trim()) return 'Please enter your full name.';
          if (val.trim().length < 3) return 'Name must be at least 3 characters.';
          if (!/^[a-zA-Z\s.'-]+$/.test(val)) return 'Name should contain letters only.';
          return '';
        }
      },
      emailAddress: {
        el: document.getElementById('emailAddress'),
        errorEl: document.getElementById('emailAddressError'),
        validate: (val) => {
          if (!val.trim()) return 'Please enter your email address.';
          const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
          if (!emailPattern.test(val.trim())) return 'Please enter a valid email address.';
          return '';
        }
      },
      phoneNumber: {
        el: document.getElementById('phoneNumber'),
        errorEl: document.getElementById('phoneNumberError'),
        validate: (val) => {
          if (!val.trim()) return 'Please enter your phone number.';
          const cleanPhone = val.replace(/[\s-]/g, '');
          if (!/^\+?[0-9]{10,12}$/.test(cleanPhone)) {
            return 'Please enter a valid 10-digit mobile or telephone number.';
          }
          return '';
        }
      },
      subject: {
        el: document.getElementById('subject'),
        errorEl: document.getElementById('subjectError'),
        validate: (val) => {
          if (!val || val === '') return 'Please select an inquiry subject.';
          return '';
        }
      },
      message: {
        el: document.getElementById('message'),
        errorEl: document.getElementById('messageError'),
        validate: (val) => {
          if (!val.trim()) return 'Please enter your message.';
          if (val.trim().length < 15) return 'Message must be at least 15 characters.';
          return '';
        }
      }
    };

    const validateField = (fieldName) => {
      const field = fields[fieldName];
      if (!field || !field.el) return true;
      const error = field.validate(field.el.value);

      if (error) {
        field.el.classList.add('is-invalid');
        field.el.classList.remove('is-valid');
        field.el.setAttribute('aria-invalid', 'true');
        if (field.errorEl) {
          field.errorEl.textContent = error;
          field.errorEl.classList.add('is-visible');
        }
        return false;
      } else {
        field.el.classList.remove('is-invalid');
        field.el.classList.add('is-valid');
        field.el.setAttribute('aria-invalid', 'false');
        if (field.errorEl) {
          field.errorEl.textContent = '';
          field.errorEl.classList.remove('is-visible');
        }
        return true;
      }
    };

    // Attach real-time input / blur validation
    Object.keys(fields).forEach(key => {
      const field = fields[key];
      if (field.el) {
        field.el.addEventListener('blur', () => validateField(key));
        field.el.addEventListener('input', () => {
          if (field.el.classList.contains('is-invalid')) {
            validateField(key);
          }
        });
      }
    });

    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();

      let isFormValid = true;
      let firstInvalidField = null;

      Object.keys(fields).forEach(key => {
        const valid = validateField(key);
        if (!valid) {
          isFormValid = false;
          if (!firstInvalidField && fields[key].el) {
            firstInvalidField = fields[key].el;
          }
        }
      });

      if (!isFormValid) {
        if (firstInvalidField) firstInvalidField.focus();
        return;
      }

      // Display the honest static demo success alert
      if (formSuccessAlert) {
        formSuccessAlert.style.display = 'block';
        formSuccessAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }

      // Reset form fields
      contactForm.reset();
      Object.keys(fields).forEach(key => {
        if (fields[key].el) {
          fields[key].el.classList.remove('is-valid');
          fields[key].el.removeAttribute('aria-invalid');
        }
      });
    });
  }

  // -------------------------------------------------------------------------
  // 8. Accessibility Controls (Font Size & High Contrast)
  // -------------------------------------------------------------------------
  const btnSmall = document.getElementById('a11ySmall');
  const btnReset = document.getElementById('a11yReset');
  const btnBig = document.getElementById('a11yBig');
  const btnContrast = document.getElementById('a11yContrast');

  // Load saved font size
  const savedFontSize = localStorage.getItem('gov_college_font_size');
  if (savedFontSize) {
    document.documentElement.style.fontSize = savedFontSize;
  }

  // Load saved contrast
  const savedContrast = localStorage.getItem('gov_college_contrast');
  if (savedContrast === 'high') {
    document.body.classList.add('high-contrast');
  }

  if (btnSmall) {
    btnSmall.addEventListener('click', () => {
      document.documentElement.style.fontSize = '14px';
      localStorage.setItem('gov_college_font_size', '14px');
    });
  }

  if (btnReset) {
    btnReset.addEventListener('click', () => {
      document.documentElement.style.fontSize = '16px';
      localStorage.setItem('gov_college_font_size', '16px');
    });
  }

  if (btnBig) {
    btnBig.addEventListener('click', () => {
      document.documentElement.style.fontSize = '18px';
      localStorage.setItem('gov_college_font_size', '18px');
    });
  }

  // -------------------------------------------------------------------------
  // 10. Online Admission Form & Payment Gateway Modal
  // -------------------------------------------------------------------------
  const admissionModal = document.getElementById('admissionModal');
  const openAdmissionBtns = document.querySelectorAll('.js-open-admission');
  const closeAdmissionBtns = document.querySelectorAll('.js-close-admission');
  const admissionForm = document.getElementById('onlineAdmissionForm');
  const stepPaneForm = document.getElementById('admissionStepForm');
  const stepPanePayment = document.getElementById('admissionStepPayment');
  const stepPaneSuccess = document.getElementById('admissionStepSuccess');
  const stepIndicator1 = document.getElementById('stepIndicator1');
  const stepIndicator2 = document.getElementById('stepIndicator2');
  const stepLine = document.getElementById('stepLine');
  const btnPayNow = document.getElementById('btnPayNow');
  const btnBackToForm = document.querySelector('.js-back-to-form');

  const openAdmissionModal = () => {
    if (!admissionModal) return;
    if (typeof fetchAdmissionFee === 'function') fetchAdmissionFee();
    admissionModal.classList.add('is-open');
    admissionModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    const firstInput = document.getElementById('candidateName') || document.getElementById('appNumber');
    if (firstInput) setTimeout(() => firstInput.focus(), 100);
  };

  const closeAdmissionModal = () => {
    if (!admissionModal) return;
    admissionModal.classList.remove('is-open');
    admissionModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  };

  openAdmissionBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      openAdmissionModal();
    });
  });

  closeAdmissionBtns.forEach(btn => {
    btn.addEventListener('click', closeAdmissionModal);
  });

  if (admissionModal) {
    admissionModal.addEventListener('click', (e) => {
      if (e.target === admissionModal) {
        closeAdmissionModal();
      }
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && admissionModal && admissionModal.classList.contains('is-open')) {
      closeAdmissionModal();
    }
  });

  // Admission Form Fields & Validation
  if (admissionForm) {
    const setFieldError = (fieldId, errorMsg) => {
      const fieldEl = document.getElementById(fieldId);
      if (!fieldEl) return;
      const parent = fieldEl.closest('.adm-field');
      const errEl = document.getElementById(fieldId + 'Error');
      if (parent) parent.classList.add('has-error');
      if (errEl) errEl.textContent = errorMsg;
    };

    const clearFieldError = (fieldId) => {
      const fieldEl = document.getElementById(fieldId);
      if (!fieldEl) return;
      const parent = fieldEl.closest('.adm-field');
      const errEl = document.getElementById(fieldId + 'Error');
      if (parent) parent.classList.remove('has-error');
      if (errEl) errEl.textContent = '';
    };

    // Realtime clear on input
    ['candidateName', 'appNumber', 'mobileNumber', 'fatherName', 'motherName', 'enrollmentNumber', 'dob', 'startYear', 'endYear', 'aadhaarCard', 'marksheet1', 'certificate'].forEach(id => {
      const el = document.getElementById(id);
      if (el) {
        el.addEventListener('input', () => clearFieldError(id));
        el.addEventListener('change', () => clearFieldError(id));
      }
    });

    admissionForm.addEventListener('reset', () => {
      ['candidateName', 'appNumber', 'mobileNumber', 'fatherName', 'motherName', 'enrollmentNumber', 'dob', 'startYear', 'endYear', 'aadhaarCard', 'marksheet1', 'marksheet2', 'marksheet3', 'marksheet4', 'marksheet5', 'certificate'].forEach(id => clearFieldError(id));
    });

    admissionForm.addEventListener('submit', (e) => {
      e.preventDefault();
      let isValid = true;
      let firstErrorEl = null;

      const candidate = document.getElementById('candidateName');
      const appNum = document.getElementById('appNumber');
      const mobNum = document.getElementById('mobileNumber');
      const father = document.getElementById('fatherName');
      const mother = document.getElementById('motherName');
      const enrollment = document.getElementById('enrollmentNumber');
      const dob = document.getElementById('dob');
      const startYear = document.getElementById('startYear');
      const endYear = document.getElementById('endYear');
      const aadhaar = document.getElementById('aadhaarCard');
      const mark1 = document.getElementById('marksheet1');
      const cert = document.getElementById('certificate');

      // Validate Candidate Name
      if (!candidate || !candidate.value.trim() || candidate.value.trim().length < 2) {
        setFieldError('candidateName', 'Please enter candidate name.');
        isValid = false;
        if (!firstErrorEl) firstErrorEl = candidate;
      } else {
        clearFieldError('candidateName');
      }

      // Validate Application Number
      if (!appNum || !appNum.value.trim()) {
        setFieldError('appNumber', 'Please enter your application number / roll number.');
        isValid = false;
        if (!firstErrorEl) firstErrorEl = appNum;
      } else {
        clearFieldError('appNumber');
      }

      // Validate Mobile Number (10 digits)
      if (!mobNum || !/^[6-9]\d{9}$/.test(mobNum.value.trim().replace(/[\s-]/g, ''))) {
        setFieldError('mobileNumber', 'Please enter a valid 10-digit mobile number.');
        isValid = false;
        if (!firstErrorEl) firstErrorEl = mobNum;
      } else {
        clearFieldError('mobileNumber');
      }

      // Validate Father Name
      if (!father || !father.value.trim() || father.value.trim().length < 2) {
        setFieldError('fatherName', "Please enter father's name.");
        isValid = false;
        if (!firstErrorEl) firstErrorEl = father;
      } else {
        clearFieldError('fatherName');
      }

      // Validate Mother Name
      if (!mother || !mother.value.trim() || mother.value.trim().length < 2) {
        setFieldError('motherName', "Please enter mother's name.");
        isValid = false;
        if (!firstErrorEl) firstErrorEl = mother;
      } else {
        clearFieldError('motherName');
      }

      // Validate DOB
      if (!dob || !dob.value) {
        setFieldError('dob', 'Please select date of birth.');
        isValid = false;
        if (!firstErrorEl) firstErrorEl = dob;
      } else {
        clearFieldError('dob');
      }

      // Validate Start Year
      const startYearVal = startYear ? startYear.value.trim() : '';
      const startYearNum = parseInt(startYearVal, 10);
      if (startYear) {
        if (!/^\d{4}$/.test(startYearVal) || startYearNum < 1950 || startYearNum > 2100) {
          setFieldError('startYear', 'Please enter a valid 4-digit start year.');
          isValid = false;
          if (!firstErrorEl) firstErrorEl = startYear;
        } else {
          clearFieldError('startYear');
        }
      }

      // Validate End Year
      const endYearVal = endYear ? endYear.value.trim() : '';
      const endYearNum = parseInt(endYearVal, 10);
      if (endYear) {
        if (!/^\d{4}$/.test(endYearVal) || endYearNum < 1950 || endYearNum > 2100) {
          setFieldError('endYear', 'Please enter a valid 4-digit end year.');
          isValid = false;
          if (!firstErrorEl) firstErrorEl = endYear;
        } else if (!Number.isNaN(startYearNum) && endYearNum < startYearNum) {
          setFieldError('endYear', 'End year cannot be earlier than start year.');
          isValid = false;
          if (!firstErrorEl) firstErrorEl = endYear;
        } else {
          clearFieldError('endYear');
        }
      }

      // Clear optional enrollment error
      if (enrollment) {
        clearFieldError('enrollmentNumber');
      }

      // Validate Aadhaar Card
      if (!aadhaar || !aadhaar.files || aadhaar.files.length === 0) {
        setFieldError('aadhaarCard', 'Please upload your Aadhaar Card copy.');
        isValid = false;
        if (!firstErrorEl) firstErrorEl = aadhaar;
      } else {
        clearFieldError('aadhaarCard');
      }

      // Validate Marksheet 1
      if (!mark1 || !mark1.files || mark1.files.length === 0) {
        setFieldError('marksheet1', 'Please upload Marksheet 1 (Secondary 10th).');
        isValid = false;
        if (!firstErrorEl) firstErrorEl = mark1;
      } else {
        clearFieldError('marksheet1');
      }

      // Validate Certificate
      if (!cert || !cert.value) {
        setFieldError('certificate', 'Please select certificate (CC/TC).');
        isValid = false;
        if (!firstErrorEl) firstErrorEl = cert;
      } else {
        clearFieldError('certificate');
      }

      if (!isValid) {
        if (firstErrorEl) firstErrorEl.focus();
        return;
      }

      // Form is Valid! Populate Summary & Open Pay Now Screen
      const candidateVal = candidate.value.trim();
      const appNumberVal = appNum.value.trim();
      const mobileVal = mobNum.value.trim();
      const fatherVal = father.value.trim();

      const summaryCandidate = document.getElementById('summaryCandidateName');
      const summaryApp = document.getElementById('summaryAppNumber');
      const summaryEnrollment = document.getElementById('summaryEnrollmentNo');
      const summarySession = document.getElementById('summarySession');
      const summaryFather = document.getElementById('summaryFatherName');
      const summaryMob = document.getElementById('summaryMobile');
      const receiptApp = document.getElementById('receiptAppNo');

      const enrollmentVal = enrollment ? enrollment.value.trim() : '';
      const sessionVal = (startYearVal && endYearVal) ? `${startYearVal}-${endYearVal}` : (startYearVal || endYearVal);

      if (summaryCandidate) summaryCandidate.textContent = candidateVal;
      if (summaryApp) summaryApp.textContent = appNumberVal;
      if (summaryEnrollment) summaryEnrollment.textContent = enrollmentVal || 'Auto-generated';
      if (summarySession) summarySession.textContent = sessionVal || '—';
      if (summaryFather) summaryFather.textContent = fatherVal;
      if (summaryMob) summaryMob.textContent = mobileVal;
      if (receiptApp) receiptApp.textContent = appNumberVal;

      // Switch to Step 2: Payment Screen
      if (stepPaneForm && stepPanePayment) {
        stepPaneForm.classList.remove('is-active');
        stepPanePayment.classList.add('is-active');
      }
      if (stepIndicator1 && stepIndicator2 && stepLine) {
        stepIndicator1.classList.remove('active');
        stepIndicator1.classList.add('completed');
        stepIndicator2.classList.add('active');
        stepLine.classList.add('active');
      }
    });
  }

  // Back to Form Button
  if (btnBackToForm) {
    btnBackToForm.addEventListener('click', () => {
      if (stepPaneForm && stepPanePayment) {
        stepPanePayment.classList.remove('is-active');
        stepPaneForm.classList.add('is-active');
      }
      if (stepIndicator1 && stepIndicator2 && stepLine) {
        stepIndicator2.classList.remove('active');
        stepIndicator1.classList.remove('completed');
        stepIndicator1.classList.add('active');
        stepLine.classList.remove('active');
      }
    });
  }

  // -------------------------------------------------------------------------
  // Razorpay Gateway Configuration & Integration
  // -------------------------------------------------------------------------
  const RAZORPAY_KEY_ID = 'rzp_live_U2NDoogrEmVOAE';
  const ADMISSION_API_URL = 'https://govtcollegepratapgarh.com/crm/api/student-application';
  const ADMISSION_FEE_API_URL = 'https://govtcollegepratapgarh.com/crm/api/admission-fee';
  const RAZORPAY_CREATE_ORDER_URL = 'https://govtcollegepratapgarh.com/crm/api/razorpay/create-order';

  // Dynamic fee state loaded from CRM Settings API
  const feeConfig = {
    admissionFee: 1.00,
    processingCharge: 0.00,
    totalFee: 1.00,
    totalFeePaise: 100
  };

  const applyFeeToUI = () => {
    const fmt = (val) => '₹' + Number(val).toFixed(2);
    const feeEl = document.getElementById('summaryAdmissionFee');
    const chargeEl = document.getElementById('summaryProcessingCharge');
    const totalEl = document.getElementById('summaryTotalAmount');
    const receiptAmtEl = document.getElementById('receiptAmountPaid');

    if (feeEl) feeEl.textContent = fmt(feeConfig.admissionFee);
    if (chargeEl) chargeEl.textContent = fmt(feeConfig.processingCharge);
    if (totalEl) totalEl.textContent = fmt(feeConfig.totalFee);
    if (receiptAmtEl) receiptAmtEl.textContent = fmt(feeConfig.totalFee);
    if (btnPayNow && !btnPayNow.disabled) {
      btnPayNow.innerHTML = `<i class="fa-solid fa-lock"></i> Pay with Razorpay (${fmt(feeConfig.totalFee)})`;
    }
  };

  const fetchAdmissionFee = async () => {
    try {
      const resp = await fetch(ADMISSION_FEE_API_URL, {
        headers: { 'Accept': 'application/json' },
        cache: 'no-store'
      });
      if (!resp.ok) return;
      const json = await resp.json();
      if (json && json.status && json.data) {
        const admFee = parseFloat(json.data.admission_fee);
        const procCharge = parseFloat(json.data.processing_charge);
        const total = parseFloat(json.data.total_fee);
        const totalPaise = parseInt(json.data.total_fee_paise, 10);
        if (!Number.isNaN(total) && total > 0) {
          feeConfig.admissionFee = Number.isNaN(admFee) ? total : admFee;
          feeConfig.processingCharge = Number.isNaN(procCharge) ? 0 : procCharge;
          feeConfig.totalFee = total;
          feeConfig.totalFeePaise = !Number.isNaN(totalPaise) && totalPaise > 0 ? totalPaise : Math.round(total * 100);
          applyFeeToUI();
        }
      }
    } catch (e) {
      // Keep fallback fee if API is unreachable
    }
  };

  // Load latest fee on page load
  fetchAdmissionFee();

  // Helper: Submit admission form data & files to CRM API after payment success
  const submitAdmissionToCRM = async (paymentResponse) => {
    const formData = new FormData();
    formData.append('candidate_name', document.getElementById('candidateName')?.value?.trim() || '');
    formData.append('application_no', document.getElementById('appNumber')?.value?.trim() || '');
    formData.append('mobile', document.getElementById('mobileNumber')?.value?.trim() || '');
    formData.append('father_name', document.getElementById('fatherName')?.value?.trim() || '');
    formData.append('mother_name', document.getElementById('motherName')?.value?.trim() || '');
    formData.append('enrollment_no', document.getElementById('enrollmentNumber')?.value?.trim() || '');
    formData.append('dob', document.getElementById('dob')?.value || '');
    formData.append('start_year', document.getElementById('startYear')?.value?.trim() || '');
    formData.append('end_year', document.getElementById('endYear')?.value?.trim() || '');
    formData.append('document_type', document.getElementById('certificate')?.value || 'cc_only');
    formData.append('razorpay_payment_id', paymentResponse.razorpay_payment_id || '');
    formData.append('razorpay_order_id', paymentResponse.razorpay_order_id || '');
    formData.append('razorpay_signature', paymentResponse.razorpay_signature || '');

    const fileFieldMap = [
      { id: 'aadhaarCard', apiField: 'aadhar_card' },
      { id: 'marksheet1', apiField: 'marksheet' },
      { id: 'marksheet2', apiField: 'marksheetone' },
      { id: 'marksheet3', apiField: 'marksheettwo' },
      { id: 'marksheet4', apiField: 'marksheetthree' },
      { id: 'marksheet5', apiField: 'marksheetfour' }
    ];

    fileFieldMap.forEach(({ id, apiField }) => {
      const inputEl = document.getElementById(id);
      if (inputEl && inputEl.files && inputEl.files.length > 0) {
        formData.append(apiField, inputEl.files[0]);
      }
    });

    const resp = await fetch(ADMISSION_API_URL, {
      method: 'POST',
      headers: {
        'Accept': 'application/json'
      },
      body: formData
    });

    const data = await resp.json().catch(() => ({}));
    if (!resp.ok || !data.status) {
      throw new Error(data.message || `Server error (${resp.status})`);
    }
    return data;
  };

  // Helper: Dynamically load Razorpay SDK if not already available
  const loadRazorpaySDK = () => {
    return new Promise((resolve) => {
      if (typeof window.Razorpay === 'function') {
        resolve(true);
        return;
      }
      const existing = document.querySelector('script[src*="checkout.razorpay.com"]');
      if (existing) {
        existing.addEventListener('load', () => resolve(true));
        existing.addEventListener('error', () => resolve(false));
        if (typeof window.Razorpay === 'function') resolve(true);
        return;
      }
      const script = document.createElement('script');
      script.src = 'https://checkout.razorpay.com/v1/checkout.js';
      script.async = true;
      script.onload = () => resolve(true);
      script.onerror = () => resolve(false);
      document.head.appendChild(script);
    });
  };

  // Pay Now Handler with Razorpay Live Gateway
  if (btnPayNow) {
    btnPayNow.addEventListener('click', async () => {
      const origText = btnPayNow.innerHTML;
      btnPayNow.disabled = true;
      btnPayNow.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Initializing Razorpay...';

      // Ensure SDK is ready
      const sdkLoaded = await loadRazorpaySDK();
      if (!sdkLoaded || typeof window.Razorpay !== 'function') {
        alert('Unable to load Razorpay payment gateway. Please check your internet connection.');
        btnPayNow.disabled = false;
        btnPayNow.innerHTML = origText;
        return;
      }

      // Collect applicant info for Razorpay prefill & notes
      const candidateVal = document.getElementById('candidateName')?.value?.trim() || '';
      const appNumberVal = document.getElementById('appNumber')?.value?.trim() || '';
      const mobileVal = document.getElementById('mobileNumber')?.value?.trim() || '';
      const fatherVal = document.getElementById('fatherName')?.value?.trim() || '';
      const motherVal = document.getElementById('motherName')?.value?.trim() || '';
      const enrollmentVal = document.getElementById('enrollmentNumber')?.value?.trim() || '';
      const dobVal = document.getElementById('dob')?.value || '';
      const startYearVal = document.getElementById('startYear')?.value?.trim() || '';
      const endYearVal = document.getElementById('endYear')?.value?.trim() || '';
      const certVal = document.getElementById('certificate')?.value || '';

      // Check selected payment method preference
      const selectedMethodEl = document.querySelector('input[name="payMethod"]:checked');
      const selectedMethod = selectedMethodEl ? selectedMethodEl.value : 'upi';

      const prefillData = {
        name: candidateVal || (fatherVal ? `${fatherVal} (Applicant/Father)` : 'Student Applicant'),
        contact: mobileVal || ''
      };
      if (selectedMethod === 'upi') {
        prefillData.method = 'upi';
      } else if (selectedMethod === 'card') {
        prefillData.method = 'card';
      } else if (selectedMethod === 'netbanking') {
        prefillData.method = 'netbanking';
      }

      // Create Razorpay order on backend (enables auto-capture & collected amount in Dashboard)
      let serverOrder = null;
      try {
        const orderResp = await fetch(RAZORPAY_CREATE_ORDER_URL, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            candidate_name: candidateVal,
            application_no: appNumberVal,
            mobile: mobileVal
          })
        });
        const orderJson = await orderResp.json().catch(() => ({}));
        if (!orderResp.ok || !orderJson.status || !orderJson.data || !orderJson.data.order_id) {
          throw new Error(orderJson.message || `Order creation failed (${orderResp.status})`);
        }
        serverOrder = orderJson.data;
        feeConfig.admissionFee = parseFloat(serverOrder.admission_fee) || feeConfig.admissionFee;
        feeConfig.processingCharge = parseFloat(serverOrder.processing_charge) || 0;
        feeConfig.totalFee = parseFloat(serverOrder.amount) || feeConfig.totalFee;
        feeConfig.totalFeePaise = parseInt(serverOrder.amount_paise, 10) || feeConfig.totalFeePaise;
        applyFeeToUI();
      } catch (orderErr) {
        console.error('Razorpay Order Error:', orderErr);
        alert('Could not create payment order: ' + (orderErr.message || 'Please try again.'));
        btnPayNow.disabled = false;
        btnPayNow.innerHTML = origText;
        return;
      }

      const razorpayOptions = {
        key: serverOrder.key || RAZORPAY_KEY_ID,
        order_id: serverOrder.order_id,
        amount: serverOrder.amount_paise || feeConfig.totalFeePaise,
        currency: serverOrder.currency || 'INR',
        name: 'Government PG College, Pratapgarh',
        description: 'Online Admission Verification & Fee (Session 2026-27)',
        image: 'images/college-logo.png',
        prefill: prefillData,
        notes: {
          candidate_name: candidateVal,
          application_no: appNumberVal,
          father_name: fatherVal,
          mother_name: motherVal,
          enrollment_no: enrollmentVal,
          dob: dobVal,
          start_year: startYearVal,
          end_year: endYearVal,
          mobile: mobileVal,
          certificate: certVal,
          session: (startYearVal && endYearVal) ? `${startYearVal}-${endYearVal}` : '2026-27',
          college: 'Government PG College, Pratapgarh'
        },
        theme: {
          color: '#1e3a8a'
        },
        handler: async function (response) {
          // Razorpay payment success callback
          const paymentId = response.razorpay_payment_id || ('PAY-' + Math.floor(10000000 + Math.random() * 90000000));
          const now = new Date();
          const dateStr = now.toLocaleDateString('en-GB') + ', ' + now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

          btnPayNow.disabled = true;
          btnPayNow.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving Application...';

          try {
            await submitAdmissionToCRM(response);
          } catch (apiErr) {
            console.error('CRM API Error:', apiErr);
            alert('Payment successful (Payment ID: ' + paymentId + '), but failed to save application in database: ' + (apiErr.message || 'Unknown error'));
          }

          const receiptTxn = document.getElementById('receiptTxnId');
          const receiptDate = document.getElementById('receiptDate');
          const receiptApp = document.getElementById('receiptAppNo');

          if (receiptTxn) receiptTxn.textContent = paymentId;
          if (receiptDate) receiptDate.textContent = dateStr;
          if (receiptApp && appNumberVal) receiptApp.textContent = appNumberVal;

          // Save receipt details in localStorage for print/verification
          try {
            localStorage.setItem('admission_receipt_data', JSON.stringify({
              paymentId: paymentId,
              candidateName: candidateVal,
              applicationNo: appNumberVal,
              fatherName: fatherVal,
              mobile: mobileVal,
              amount: '₹' + Number(feeConfig.totalFee).toFixed(2),
              date: dateStr,
              status: 'CONFIRMED (PROVISIONAL)',
              gateway: 'Razorpay'
            }));
          } catch (e) {}

          // Switch to Step 3: Success Receipt
          if (stepPanePayment && stepPaneSuccess) {
            stepPanePayment.classList.remove('is-active');
            stepPaneSuccess.classList.add('is-active');
          }
          if (stepIndicator2) {
            stepIndicator2.classList.remove('active');
            stepIndicator2.classList.add('completed');
          }

          btnPayNow.disabled = false;
          btnPayNow.innerHTML = origText;
        },
        modal: {
          ondismiss: function () {
            btnPayNow.disabled = false;
            btnPayNow.innerHTML = origText;
          }
        }
      };

      try {
        const rzp = new window.Razorpay(razorpayOptions);
        rzp.on('payment.failed', function (resp) {
          btnPayNow.disabled = false;
          btnPayNow.innerHTML = origText;
          const desc = (resp && resp.error && resp.error.description) 
            ? resp.error.description 
            : 'Payment failed or cancelled. Please try again.';
          alert('Payment Unsuccessful: ' + desc);
        });
        rzp.open();
      } catch (err) {
        console.error('Razorpay Error:', err);
        btnPayNow.disabled = false;
        btnPayNow.innerHTML = origText;
        alert('Could not initialize Razorpay checkout. ' + (err.message || ''));
      }
    });
  }
});
