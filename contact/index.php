<?php
session_start();
ini_set('display_errors', '0');
header('Cache-Control: no-store');
function e($v){return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');}
function field($key){return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';}
if (empty($_SESSION['contact_token'])) $_SESSION['contact_token']=bin2hex(random_bytes(32));
$values=['first'=>'','last'=>'','email'=>'','company'=>'','website'=>'','message'=>''];
$error=''; $success=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
 foreach($values as $key=>$unused) $values[$key]=field($key);
 if (!hash_equals($_SESSION['contact_token'],field('token')) || field('fax')!=='' || time()-($_SESSION['contact_started']??time())<2 || time()-($_SESSION['last_contact']??0)<60) {
  $error='Please refresh the page and try again in a moment.';
 } elseif (!$values['first'] || !$values['last'] || !$values['company'] || !filter_var($values['email'],FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/',$values['email']) || strlen($values['email'])>254 || strlen($values['first'])>100 || strlen($values['last'])>100 || strlen($values['company'])>200 || strlen($values['website'])>500 || strlen($values['message'])>4000) {
  $error='Please check your name, work email and company, and keep your message under 4,000 characters.';
 } else {
  $body="New Deepwell website inquiry\n\n";
  foreach($values as $key=>$value) $body.=ucfirst($key).": ".$value."\n";
  $headers="From: Deepwell Website <andrew@deepwellmedia.com>\r\nReply-To: ".$values['email']."\r\nContent-Type: text/plain; charset=UTF-8";
  if (@mail('andrew@deepwellmedia.com','New Deepwell website inquiry',$body,$headers)) {
   $_SESSION['last_contact']=time(); $_SESSION['contact_token']=bin2hex(random_bytes(32)); $_SESSION['contact_success']=true;
   header('Location: /contact/?sent=1',true,303); exit;
  }
  $error='Your message could not be sent. Please try again later.';
 }
 http_response_code(422);
}
if ($_SERVER['REQUEST_METHOD']==='GET') {
 $success=isset($_GET['sent']) && !empty($_SESSION['contact_success']);
 unset($_SESSION['contact_success']);
 $_SESSION['contact_started']=time();
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Let's Talk | Deepwell Media</title><meta name="description" content="Start a conversation with Deepwell Media about turning your company’s expertise into original media."><link rel="canonical" href="https://deepwellmedia.com/contact/"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="/styles.css"><script async src="https://www.googletagmanager.com/gtag/js?id=G-HE05674YT4"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-HE05674YT4');</script><link rel="icon" type="image/svg+xml" href="/favicon.svg">
</head><body><header><a class="brand" href="/"><picture><source media="(max-width:560px)" srcset="/assets/deepwell-mobile-primary.svg"><img src="/assets/deepwell-desktop-primary.svg" alt="Deepwell Media" width="121" height="29"></picture></a><nav><a href="/#approach">How It Works</a><a href="/#engine">What We Create</a><a href="/#fit">Who It's For</a><a href="/#about">About</a></nav><a class="button small" href="/"><span>Home</span><b>→</b></a></header><main class="contact-layout"><div class="contact-intro"><p class="eyebrow">LET'S TALK</p><h1>Let's start a <em>conversation.</em></h1><p>Tell us a little about your company. We'll explore how Deepwell can turn your team's expertise and industry relationships into something more valuable.</p></div><div class="contact-panel"><?php if($success): ?><h2>Thanks for reaching out.</h2><p>Your inquiry has been submitted. Andrew will be in touch.</p><a class="button" href="/">Back to home</a><script>gtag('event','generate_lead');</script><?php else: ?><h2>Tell us about your company.</h2><?php if($error): ?><p role="alert" class="form-error"><?=e($error)?></p><?php endif; ?><form method="post" action="/contact/"><input type="hidden" name="token" value="<?=e($_SESSION['contact_token'])?>"><div class="trap" aria-hidden="true"><label>Fax<input name="fax" tabindex="-1" autocomplete="off"></label></div><div class="form-pair"><label>First name <span aria-hidden="true">*</span><input name="first" type="text" required maxlength="100" autocomplete="given-name" value="<?=e($values['first'])?>"></label><label>Last name <span aria-hidden="true">*</span><input name="last" type="text" required maxlength="100" autocomplete="family-name" value="<?=e($values['last'])?>"></label></div><label>Work email <span aria-hidden="true">*</span><input name="email" type="email" required maxlength="254" autocomplete="email" value="<?=e($values['email'])?>"></label><label>Company name <span aria-hidden="true">*</span><input name="company" type="text" required maxlength="200" autocomplete="organization" value="<?=e($values['company'])?>"></label><label>Company website (optional)<input name="website" type="text"  maxlength="500" autocomplete="url" value="<?=e($values['website'])?>"></label><label>What are you hoping to accomplish? (optional)<textarea name="message" rows="5" maxlength="4000"><?=e($values['message'])?></textarea></label><p class="form-note">We use your information to respond to your inquiry. <a href="/privacy/">Privacy policy</a>.</p><button class="button" type="submit">Start a conversation <b>→</b></button></form><?php endif; ?></div></main><footer><a class="brand lightbrand" href="/"><picture><source media="(max-width:560px)" srcset="/assets/deepwell-mobile-reversed.svg"><img src="/assets/deepwell-desktop-reversed.svg" alt="Deepwell Media" width="121" height="29"></picture></a><p>Turn expertise into influence.</p><a href="/privacy/">Privacy</a><p>© 2026 Deepwell Media</p></footer></body></html>