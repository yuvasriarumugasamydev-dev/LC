(function () {
  'use strict';

  if (document.querySelector('.lc-guided-chat')) return;

  const phoneNumbers = ['+91 99430 42369', '+91 94860 42369', '+91 81480 42369'];
  const whatsappUrl = 'https://wa.me/919486042369';
  const email = 'info@lifechangersind.com';
  const address = '5/106A, JJ Nagar, Reddiarpatti, Tirunelveli, Tamil Nadu 627007';
  const mapUrl = 'https://maps.google.com/?q=' + encodeURIComponent(address);

  const services = [
    { label: 'Web Development', href: 'web-development.html', text: 'Responsive business websites, e-commerce stores and web applications built for speed, usability and growth.' },
    { label: 'Mobile App Development', href: 'app-development.html', text: 'Android, iOS and cross-platform apps with clear user experiences and reliable performance.' },
    { label: 'Software Development', href: 'software-development.html', text: 'Custom business software, ERP systems, SaaS platforms, billing tools and API integrations.' },
    { label: 'AI & Automation Solutions', href: 'ai-solutions.html', text: 'AI assistants, chatbots, predictive tools and workflow automation tailored to your business.' },
    { label: 'Digital Marketing & SEO', href: 'digital-marketing.html', text: 'SEO, social media, paid campaigns and content strategy to grow reach and qualified leads.' },
    { label: 'Graphic Design & Branding', href: 'graphics-design.html', text: 'Brand identities, logos, marketing creatives, print designs and video content.' }
  ];

  const products = [
    { label: 'LC Academy', text: 'An AI-supported learning platform with courses, quizzes, career paths and a 24/7 study assistant.', href: 'https://lcacademy.in/', cta: 'Explore LC Academy' },
    { label: 'Resume Builder', text: 'Create polished, ATS-friendly resumes with AI writing help and ready-to-use formats.', href: 'https://createfreeresume.in/', cta: 'Build a Resume' },
    { label: 'Juicy', text: 'A messaging platform for instant chat, group conversations, voice and video calls, and games.', href: 'https://juicyapp.in/', cta: 'Open Juicy' },
    { label: 'AVPay', text: 'Billing software for invoices, payments and day-to-day business records. Annual plans start at ₹499.', href: 'https://www.asvpay.com/', cta: 'Try AVPay' },
    { label: 'Goyee', text: 'WhatsApp marketing tools for bulk campaigns, contact discovery and scheduled messages. Plans start at ₹49.', href: 'https://goye.in/whatsapp-bulk-message-sender', cta: 'Explore Goyee' },
    { label: 'LC Studio Manager', text: 'Manage albums, frames, user roles and secure subscriptions from one studio platform.' },
    { label: 'Financio', text: 'Apply for loans, complete KYC, track application status and review repayments.' },
    { label: 'LC Review Hub', text: 'A review platform for ratings, comments, product links and review management.' },
    { label: 'Swap Knowledge', text: 'Connect learners with subject experts, staff profiles, live sessions and learning support.' },
    { label: 'Subscription Manager', text: 'Manage products, client subscriptions, invoices, renewals, reminders and revenue.' },
    { label: 'Corner Stone', text: 'Tools for community membership, contributions, expenses, inventory and announcements.' },
    { label: 'Quick Cart', text: 'Retail billing with flexible pricing, stock updates, customer records and transaction history.' },
    { label: 'Wasfah', text: 'Create, preview, brand and download or share invoices without signing up.' },
    { label: 'Nexo', text: 'Tax-ready retail billing with product and stock control, printable bills and customer history.' },
    { label: 'Elixir', text: 'Barcode labels and scan-based checkout with live inventory and low-stock alerts.' },
    { label: 'Mission Map', text: 'Team attendance, location verification, task tracking, leave approvals and communication.' },
    { label: 'Enzo', text: 'Retail operations with tax-ready invoices, batch and expiry tracking, stock and sales reports.' },
    { label: 'Aziel', text: 'Secure employee management with GPS check-ins, tasks, attendance and role-based access.' },
    { label: 'Chraz', text: 'Restaurant tools for menus, grocery and expiry tracking, staff attendance and billing.' },
    { label: 'Priscillic', text: 'A Christian music app with streaming, karaoke, chord sheets and AI-powered recommendations.' },
    { label: 'Blaze Runner', text: 'An endless runner game with obstacles, collectibles, quizzes and dynamic challenges.' }
  ];

  const root = document.createElement('div');
  root.className = 'lc-guided-chat';
  root.innerHTML = `
    <section class="lc-chat-panel" aria-label="Life Changers IND guided chat" aria-hidden="true">
      <header class="lc-chat-header">
        <img src="assets/logo/image-mark-transparent.png" alt="" class="lc-chat-logo">
        <div class="lc-chat-brand"><strong>Mr. Paul</strong><span>Life Changers IND · How can we help you?</span></div>
        <button class="lc-chat-close" type="button" aria-label="Close chat"><i class="fas fa-times" aria-hidden="true"></i></button>
      </header>
      <div class="lc-chat-messages" aria-live="polite" aria-relevant="additions"></div>
      <div class="lc-chat-options" aria-label="Chat options"></div>
    </section>`;
  document.body.appendChild(root);

  let launcher = document.getElementById('backToTop');
  if (launcher) {
    launcher.classList.add('lc-chat-launcher');
    launcher.innerHTML = '<img src="New%20Compressed%20(zipped)%20Folder/Festive%20Santa%20Hat%20Portrait%20Transparent%20v2.png" alt="Open chat" class="lc-chat-avatar-gif">';
    launcher.title = 'Open Life Changers IND chat';
    launcher.setAttribute('aria-label', 'Open Life Changers IND chat');
    launcher.setAttribute('aria-expanded', 'false');
  } else {
    launcher = document.createElement('button');
    launcher.className = 'lc-chat-launcher';
    launcher.type = 'button';
    launcher.setAttribute('aria-label', 'Open Life Changers IND chat');
    launcher.setAttribute('aria-expanded', 'false');
    launcher.innerHTML = '<img src="New%20Compressed%20(zipped)%20Folder/Festive%20Santa%20Hat%20Portrait%20Transparent%20v2.png" alt="Open chat" class="lc-chat-avatar-gif">';
    root.appendChild(launcher);
  }
  const panel = root.querySelector('.lc-chat-panel');
  const messages = root.querySelector('.lc-chat-messages');
  const options = root.querySelector('.lc-chat-options');

  function addMessage(text, kind) {
    const bubble = document.createElement('div');
    bubble.className = 'lc-chat-message ' + (kind || 'bot');
    bubble.textContent = text;
    messages.appendChild(bubble);
    messages.scrollTop = messages.scrollHeight;
  }

  function setOptions(items) {
    options.replaceChildren();
    options.classList.toggle('has-many', items.length > 8);
    items.forEach(function (item) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'lc-chat-option' + (item.primary ? ' primary' : '');
      button.textContent = item.label;
      button.addEventListener('click', function () { item.action(); });
      options.appendChild(button);
    });
  }

  function showContactFooter() {
    const card = document.createElement('div');
    card.className = 'lc-chat-contact-card';
    const intro = document.createElement('strong');
    intro.textContent = 'Contact Life Changers IND';
    card.appendChild(intro);
    const mail = document.createElement('a');
    mail.href = 'mailto:' + email;
    mail.textContent = '\u2709 ' + email;
    card.appendChild(mail);
    phoneNumbers.forEach(function (number) {
      const link = document.createElement('a');
      link.href = 'tel:' + number.replace(/[^\d+]/g, '');
      link.textContent = '\u260E ' + number;
      card.appendChild(link);
    });
    const wa = document.createElement('a');
    wa.href = whatsappUrl;
    wa.target = '_blank';
    wa.rel = 'noopener noreferrer';
    wa.textContent = 'WhatsApp us';
    wa.className = 'lc-chat-wa-link';
    card.appendChild(wa);
    messages.appendChild(card);
    messages.scrollTop = messages.scrollHeight;
  }

  function mainMenu(withWelcome) {
    if (withWelcome) addMessage("Hi, I'm Mr. Paul! Choose an option below and I'll guide you to the right information.", 'bot');
    setOptions([
      { label: 'Services', action: showServices },
      { label: 'Products', action: showProducts },
      { label: 'Contact Us', action: showContact },
      { label: 'Location', action: showLocation },
      { label: 'Careers', action: showCareers }
    ]);
  }

  function backOption() {
    return { label: 'Back to Main Menu', action: function () { addMessage('Main menu', 'user'); mainMenu(false); } };
  }

  function showServices() {
    addMessage('Services', 'user');
    addMessage('Choose a service to see what we offer.', 'bot');
    setOptions(services.map(function (service) {
      return { label: service.label, action: function () { showService(service); } };
    }).concat([backOption()]));
  }

  function showService(service) {
    addMessage(service.label, 'user');
    addMessage(service.text, 'bot');
    showContactFooter();
    setOptions([
      { label: 'View service details', primary: true, action: function () { window.location.href = service.href; } },
      backOption()
    ]);
  }

  function showProducts() {
    addMessage('Products', 'user');
    addMessage('Choose a product. Scroll through the buttons below to see the complete product list.', 'bot');
    setOptions(products.map(function (product) {
      return { label: product.label, action: function () { showProduct(product); } };
    }).concat([backOption()]));
  }

  function showProduct(product) {
    addMessage(product.label, 'user');
    addMessage(product.text, 'bot');
    showContactFooter();
    setOptions([
      { label: product.cta || 'Ask about this product', primary: true, action: function () {
        if (product.href) window.open(product.href, '_blank', 'noopener');
        else showContact();
      } },
      { label: 'Product enquiries', action: showContact },
      backOption()
    ]);
  }

  function showContact() {
    addMessage('Contact Us', 'user');
    addMessage('Reach our team by email, phone or WhatsApp.', 'bot');
    showContactFooter();
    setOptions([
      { label: 'Open contact page', primary: true, action: function () { window.location.href = 'contact.html'; } },
      backOption()
    ]);
  }

  function showLocation() {
    addMessage('Location', 'user');
    addMessage(address, 'bot');
    setOptions([
      { label: 'Open in Google Maps', primary: true, action: function () { window.open(mapUrl, '_blank', 'noopener'); } },
      backOption()
    ]);
  }

  function showCareers() {
    addMessage('Internships & Careers', 'user');
    addMessage('Explore internship training or current career opportunities at Life Changers IND.', 'bot');
    setOptions([
      { label: 'Internship', primary: true, action: function () { window.location.href = 'internship.html'; } },
      { label: 'Careers', action: function () { window.location.href = 'careers.html'; } },
      backOption()
    ]);
  }

  function openChat() {
    panel.classList.add('is-open');
    panel.setAttribute('aria-hidden', 'false');
    launcher.setAttribute('aria-expanded', 'true');
    if (!messages.childElementCount) mainMenu(true);
    root.querySelector('.lc-chat-close').focus();
  }

  function closeChat() {
    panel.classList.remove('is-open');
    panel.setAttribute('aria-hidden', 'true');
    launcher.setAttribute('aria-expanded', 'false');
    launcher.focus();
  }

  launcher.addEventListener('click', openChat);
  root.querySelector('.lc-chat-close').addEventListener('click', closeChat);
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && panel.classList.contains('is-open')) closeChat();
  });
})();
