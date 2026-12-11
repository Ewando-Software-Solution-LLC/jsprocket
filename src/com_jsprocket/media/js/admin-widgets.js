/**
 * JSprocket – copy shortcode buttons in the backend.
 * (C) 2026 Ewando LLC – GNU General Public License version 2 or later
 */
document.addEventListener('click', async (event) => {
  const button = event.target.closest('.jps-copy');

  if (!button) {
    return;
  }

  const code = button.dataset.shortcode || '';

  try {
    await navigator.clipboard.writeText(code);
  } catch {
    // Fallback for non-secure contexts (plain http on hosts other than localhost)
    const helper = document.createElement('textarea');
    helper.value = code;
    helper.setAttribute('readonly', '');
    helper.style.position = 'fixed';
    helper.style.opacity = '0';
    document.body.append(helper);
    helper.select();
    document.execCommand('copy');
    helper.remove();
  }

  Joomla.renderMessages({ message: [Joomla.Text._('COM_JSPROCKET_SHORTCODE_COPIED').replace('%s', code)] });
});

// Picture card pickers that reload the form (layout): show that something happens
document.addEventListener('change', (event) => {
  const input = event.target.closest?.('.jps-picker input[onchange]');

  if (input) {
    input.closest('.jps-picker').classList.add('is-reloading');
  }
});

// Back/forward cache: never show a picker stuck in the loading state
window.addEventListener('pageshow', () => {
  document.querySelectorAll('.jps-picker.is-reloading').forEach((picker) => picker.classList.remove('is-reloading'));
});

// Layout field: dialog with all layouts
document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-jps-dialog-open]');

  if (opener) {
    const dialog = document.getElementById(opener.dataset.jpsDialogOpen);

    if (dialog) {
      dialog.showModal();
      dialog.querySelector('input:checked')?.closest('[data-jps-search-item]')?.scrollIntoView({ block: 'nearest' });
      dialog.querySelector('[data-jps-search]')?.focus();
    }

    return;
  }

  if (event.target.closest('[data-jps-dialog-close]')) {
    event.target.closest('dialog')?.close();

    return;
  }

  // Click on the backdrop (outside the dialog box) closes it
  if (event.target instanceof HTMLDialogElement && event.target.classList.contains('jps-dialog')) {
    const box = event.target.getBoundingClientRect();
    const inside = event.clientX >= box.left && event.clientX <= box.right && event.clientY >= box.top && event.clientY <= box.bottom;

    if (!inside) {
      event.target.close();
    }
  }
});

// Search boxes: filter the cards of a picker by title and description
document.addEventListener('input', (event) => {
  const input = event.target.closest?.('[data-jps-search]');

  if (!input) {
    return;
  }

  const picker = document.getElementById(input.dataset.jpsSearch);
  const box = input.closest('.jps-search');
  const words = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
  let shown = 0;

  picker?.querySelectorAll('[data-jps-search-item]').forEach((card) => {
    const text = card.textContent.toLowerCase();
    const match = words.every((word) => text.includes(word));

    card.hidden = !match;
    shown += match ? 1 : 0;
  });

  box.querySelector('.jps-search-empty').hidden = shown > 0;

  const status = box.querySelector('[data-jps-search-status]');

  if (status) {
    status.textContent = (status.dataset.text || '%d').replace('%d', String(shown));
  }
});

// Enter in a search box must not submit the edit form; on the "New" page it opens the only match
document.addEventListener('keydown', (event) => {
  const input = event.target.closest?.('[data-jps-search]');

  if (!input || event.key !== 'Enter') {
    return;
  }

  event.preventDefault();

  const visible = [...(document.getElementById(input.dataset.jpsSearch)?.querySelectorAll('[data-jps-search-item]:not([hidden])') || [])];

  if (visible.length === 1) {
    visible[0].click();
  }
});

// ---- Icon of an entry: choose from a searchable list instead of typing class names --------------------
// Enhances text fields with the class "jps-icon-field" (layout.xml). The value stays a class string
// such as "fa-solid fa-star". Icons: Font Awesome Free 6.7.2, which Joomla ships.
(() => {
  const ICONS = {
    solid: 'address-book address-card align-center align-justify align-left align-right anchor anchor-circle-check anchor-circle-exclamation anchor-circle-xmark anchor-lock angle-down angle-left angle-right angle-up angles-down angles-left angles-right angles-up ankh apple-whole archway arrow-down arrow-down-1-9 arrow-down-9-1 arrow-down-a-z arrow-down-long arrow-down-short-wide arrow-down-up-across-line arrow-down-up-lock arrow-down-wide-short arrow-down-z-a arrow-left arrow-left-long arrow-pointer arrow-right arrow-right-arrow-left arrow-right-from-bracket arrow-right-long arrow-right-to-bracket arrow-right-to-city arrow-rotate-left arrow-rotate-right arrow-trend-down arrow-trend-up arrow-turn-down arrow-turn-up arrow-up arrow-up-1-9 arrow-up-9-1 arrow-up-a-z arrow-up-from-bracket arrow-up-from-ground-water arrow-up-from-water-pump arrow-up-long arrow-up-right-dots arrow-up-right-from-square arrow-up-short-wide arrow-up-wide-short arrow-up-z-a arrows-down-to-line arrows-down-to-people arrows-left-right arrows-left-right-to-line arrows-rotate arrows-spin arrows-split-up-and-left arrows-to-circle arrows-to-dot arrows-to-eye arrows-turn-right arrows-turn-to-dots arrows-up-down arrows-up-down-left-right arrows-up-to-line atom audio-description austral-sign award baby baby-carriage backward backward-fast backward-step bacon bacteria bacterium bag-shopping bahai baht-sign ban ban-smoking bandage bangladeshi-taka-sign barcode bars bars-progress bars-staggered baseball baseball-bat-ball basket-shopping basketball bath battery-empty battery-full battery-half battery-quarter battery-three-quarters bed bed-pulse beer-mug-empty bell bell-concierge bell-slash bezier-curve bicycle binoculars biohazard bitcoin-sign blender blender-phone blog bold bolt bolt-lightning bomb bone bong book book-atlas book-bible book-bookmark book-journal-whills book-medical book-open book-open-reader book-quran book-skull book-tanakh bookmark border-all border-none border-top-left bore-hole bottle-droplet bottle-water bowl-food bowl-rice bowling-ball box box-archive box-open box-tissue boxes-packing boxes-stacked braille brain brazilian-real-sign bread-slice bridge bridge-circle-check bridge-circle-exclamation bridge-circle-xmark bridge-lock bridge-water briefcase briefcase-medical broom broom-ball brush bucket bug bug-slash bugs building building-circle-arrow-right building-circle-check building-circle-exclamation building-circle-xmark building-columns building-flag building-lock building-ngo building-shield building-un building-user building-wheat bullhorn bullseye burger burst bus bus-simple business-time cable-car cake-candles calculator calendar calendar-check calendar-day calendar-days calendar-minus calendar-plus calendar-week calendar-xmark camera camera-retro camera-rotate campground candy-cane cannabis capsules car car-battery car-burst car-on car-rear car-side car-tunnel caravan caret-down caret-left caret-right caret-up carrot cart-arrow-down cart-flatbed cart-flatbed-suitcase cart-plus cart-shopping cash-register cat cedi-sign cent-sign certificate chair chalkboard chalkboard-user champagne-glasses charging-station chart-area chart-bar chart-column chart-diagram chart-gantt chart-line chart-pie chart-simple check check-double check-to-slot cheese chess chess-bishop chess-board chess-king chess-knight chess-pawn chess-queen chess-rook chevron-down chevron-left chevron-right chevron-up child child-combatant child-dress child-reaching children church circle circle-arrow-down circle-arrow-left circle-arrow-right circle-arrow-up circle-check circle-chevron-down circle-chevron-left circle-chevron-right circle-chevron-up circle-dollar-to-slot circle-dot circle-down circle-exclamation circle-h circle-half-stroke circle-info circle-left circle-minus circle-nodes circle-notch circle-pause circle-play circle-plus circle-question circle-radiation circle-right circle-stop circle-up circle-user circle-xmark city clapperboard clipboard clipboard-check clipboard-list clipboard-question clipboard-user clock clock-rotate-left clone closed-captioning cloud cloud-arrow-down cloud-arrow-up cloud-bolt cloud-meatball cloud-moon cloud-moon-rain cloud-rain cloud-showers-heavy cloud-showers-water cloud-sun cloud-sun-rain clover code code-branch code-commit code-compare code-fork code-merge code-pull-request coins colon-sign comment comment-dollar comment-dots comment-medical comment-nodes comment-slash comment-sms comments comments-dollar compact-disc compass compass-drafting compress computer computer-mouse cookie cookie-bite copy copyright couch cow credit-card crop crop-simple cross crosshairs crow crown crutch cruzeiro-sign cube cubes cubes-stacked database delete-left democrat desktop dharmachakra diagram-next diagram-predecessor diagram-project diagram-successor diamond diamond-turn-right dice dice-d20 dice-d6 dice-five dice-four dice-one dice-six dice-three dice-two disease display divide dna dog dolly dong-sign door-closed door-open dove down-left-and-up-right-to-center down-long download dragon draw-polygon droplet droplet-slash drum drum-steelpan drumstick-bite dumbbell dumpster dumpster-fire dungeon ear-deaf ear-listen earth-africa earth-americas earth-asia earth-europe earth-oceania egg eject elevator ellipsis ellipsis-vertical envelope envelope-circle-check envelope-open envelope-open-text envelopes-bulk eraser ethernet euro-sign expand explosion eye eye-dropper eye-low-vision eye-slash face-angry face-dizzy face-flushed face-frown face-frown-open face-grimace face-grin face-grin-beam face-grin-beam-sweat face-grin-hearts face-grin-squint face-grin-squint-tears face-grin-stars face-grin-tears face-grin-tongue face-grin-tongue-squint face-grin-tongue-wink face-grin-wide face-grin-wink face-kiss face-kiss-beam face-kiss-wink-heart face-laugh face-laugh-beam face-laugh-squint face-laugh-wink face-meh face-meh-blank face-rolling-eyes face-sad-cry face-sad-tear face-smile face-smile-beam face-smile-wink face-surprise face-tired fan faucet faucet-drip fax feather feather-pointed ferry file file-arrow-down file-arrow-up file-audio file-circle-check file-circle-exclamation file-circle-minus file-circle-plus file-circle-question file-circle-xmark file-code file-contract file-csv file-excel file-export file-fragment file-half-dashed file-image file-import file-invoice file-invoice-dollar file-lines file-medical file-pdf file-pen file-powerpoint file-prescription file-shield file-signature file-video file-waveform file-word file-zipper fill fill-drip film filter filter-circle-dollar filter-circle-xmark fingerprint fire fire-burner fire-extinguisher fire-flame-curved fire-flame-simple fish fish-fins flag flag-checkered flag-usa flask flask-vial floppy-disk florin-sign folder folder-closed folder-minus folder-open folder-plus folder-tree font font-awesome football forward forward-fast forward-step franc-sign frog futbol gamepad gas-pump gauge gauge-high gauge-simple gauge-simple-high gavel gear gears gem genderless ghost gift gifts glass-water glass-water-droplet glasses globe golf-ball-tee gopuram graduation-cap greater-than-equal grip grip-lines grip-lines-vertical grip-vertical group-arrows-rotate guarani-sign guitar gun hammer hamsa hand hand-back-fist hand-dots hand-fist hand-holding hand-holding-dollar hand-holding-droplet hand-holding-hand hand-holding-heart hand-holding-medical hand-lizard hand-middle-finger hand-peace hand-point-down hand-point-left hand-point-right hand-point-up hand-pointer hand-scissors hand-sparkles hand-spock handcuffs hands hands-asl-interpreting hands-bound hands-bubbles hands-clapping hands-holding hands-holding-child hands-holding-circle hands-praying handshake handshake-angle handshake-simple handshake-simple-slash handshake-slash hanukiah hard-drive hat-cowboy hat-cowboy-side hat-wizard head-side-cough head-side-cough-slash head-side-mask head-side-virus heading headphones headphones-simple headset heart heart-circle-bolt heart-circle-check heart-circle-exclamation heart-circle-minus heart-circle-plus heart-circle-xmark heart-crack heart-pulse helicopter helicopter-symbol helmet-safety helmet-un hexagon-nodes hexagon-nodes-bolt highlighter hill-avalanche hill-rockslide hippo hockey-puck holly-berry horse horse-head hospital hospital-user hot-tub-person hotdog hotel hourglass hourglass-end hourglass-half hourglass-start house house-chimney house-chimney-crack house-chimney-medical house-chimney-user house-chimney-window house-circle-check house-circle-exclamation house-circle-xmark house-crack house-fire house-flag house-flood-water house-flood-water-circle-arrow-right house-laptop house-lock house-medical house-medical-circle-check house-medical-circle-exclamation house-medical-circle-xmark house-medical-flag house-signal house-tsunami house-user hryvnia-sign hurricane i-cursor ice-cream icicles icons id-badge id-card id-card-clip igloo image image-portrait images inbox indent indian-rupee-sign industry infinity info italic jar jar-wheat jedi jet-fighter jet-fighter-up joint jug-detergent kaaba key keyboard khanda kip-sign kit-medical kitchen-set kiwi-bird land-mine-on landmark landmark-dome landmark-flag language laptop laptop-code laptop-file laptop-medical lari-sign layer-group leaf left-long left-right lemon less-than-equal life-ring lightbulb lines-leaning link link-slash lira-sign list list-check list-ol list-ul litecoin-sign location-arrow location-crosshairs location-dot location-pin location-pin-lock lock lock-open locust lungs lungs-virus magnet magnifying-glass magnifying-glass-arrow-right magnifying-glass-chart magnifying-glass-dollar magnifying-glass-location magnifying-glass-minus magnifying-glass-plus manat-sign map map-location map-location-dot map-pin marker mars mars-and-venus mars-and-venus-burst mars-double mars-stroke mars-stroke-right mars-stroke-up martini-glass martini-glass-citrus martini-glass-empty mask mask-face mask-ventilator masks-theater mattress-pillow maximize medal memory menorah mercury message meteor microchip microphone microphone-lines microphone-lines-slash microphone-slash microscope mill-sign minimize minus mitten mobile mobile-button mobile-retro mobile-screen mobile-screen-button money-bill money-bill-1 money-bill-1-wave money-bill-transfer money-bill-trend-up money-bill-wave money-bill-wheat money-bills money-check money-check-dollar monument moon mortar-pestle mosque mosquito mosquito-net motorcycle mound mountain mountain-city mountain-sun mug-hot mug-saucer music naira-sign network-wired neuter newspaper not-equal notdef note-sticky notes-medical object-group object-ungroup oil-can oil-well om otter outdent pager paint-roller paintbrush palette pallet panorama paper-plane paperclip parachute-box paragraph passport paste pause paw peace pen pen-clip pen-fancy pen-nib pen-ruler pen-to-square pencil people-arrows people-carry-box people-group people-line people-pulling people-robbery people-roof pepper-hot person person-arrow-down-to-line person-arrow-up-from-line person-biking person-booth person-breastfeeding person-burst person-cane person-chalkboard person-circle-check person-circle-exclamation person-circle-minus person-circle-plus person-circle-question person-circle-xmark person-digging person-dots-from-line person-dress person-dress-burst person-drowning person-falling person-falling-burst person-half-dress person-harassing person-hiking person-military-pointing person-military-rifle person-military-to-person person-praying person-pregnant person-rays person-rifle person-running person-shelter person-skating person-skiing person-skiing-nordic person-snowboarding person-swimming person-through-window person-walking person-walking-arrow-loop-left person-walking-arrow-right person-walking-dashed-line-arrow-right person-walking-luggage person-walking-with-cane peseta-sign peso-sign phone phone-flip phone-slash phone-volume photo-film piggy-bank pills pizza-slice place-of-worship plane plane-arrival plane-circle-check plane-circle-exclamation plane-circle-xmark plane-departure plane-lock plane-slash plane-up plant-wilt plate-wheat play plug plug-circle-bolt plug-circle-check plug-circle-exclamation plug-circle-minus plug-circle-plus plug-circle-xmark plus-minus podcast poo poo-storm poop power-off prescription prescription-bottle prescription-bottle-medical print pump-medical pump-soap puzzle-piece qrcode quote-left quote-right radiation radio rainbow ranking-star receipt record-vinyl rectangle-ad rectangle-list rectangle-xmark recycle registered repeat reply reply-all republican restroom retweet ribbon right-from-bracket right-left right-long right-to-bracket ring road road-barrier road-bridge road-circle-check road-circle-exclamation road-circle-xmark road-lock road-spikes robot rocket rotate rotate-left rotate-right route rss ruble-sign rug ruler ruler-combined ruler-horizontal ruler-vertical rupee-sign rupiah-sign sack-dollar sack-xmark sailboat satellite satellite-dish scale-balanced scale-unbalanced scale-unbalanced-flip school school-circle-check school-circle-exclamation school-circle-xmark school-flag school-lock scissors screwdriver screwdriver-wrench scroll scroll-torah sd-card section seedling server shapes share share-from-square share-nodes sheet-plastic shekel-sign shield shield-cat shield-dog shield-halved shield-heart shield-virus ship shirt shoe-prints shop shop-lock shop-slash shower shrimp shuffle shuttle-space sign-hanging signal signature signs-post sim-card sink sitemap skull skull-crossbones slash sleigh sliders smog smoking snowflake snowman snowplow soap socks solar-panel sort sort-down sort-up spa spaghetti-monster-flying spell-check spider spinner splotch spoon spray-can spray-can-sparkles square square-arrow-up-right square-binary square-caret-down square-caret-left square-caret-right square-caret-up square-check square-envelope square-full square-h square-minus square-nfi square-parking square-pen square-person-confined square-phone square-phone-flip square-plus square-poll-horizontal square-poll-vertical square-root-variable square-rss square-share-nodes square-up-right square-virus square-xmark staff-snake stairs stamp stapler star star-and-crescent star-half star-half-stroke star-of-david star-of-life sterling-sign stethoscope stop stopwatch stopwatch-20 store store-slash street-view strikethrough stroopwafel subscript suitcase suitcase-medical suitcase-rolling sun sun-plant-wilt superscript swatchbook synagogue syringe table table-cells table-cells-column-lock table-cells-large table-cells-row-lock table-cells-row-unlock table-columns table-list table-tennis-paddle-ball tablet tablet-button tablet-screen-button tablets tachograph-digital tag tags tape tarp tarp-droplet taxi teeth teeth-open temperature-arrow-down temperature-arrow-up temperature-empty temperature-full temperature-half temperature-high temperature-low temperature-quarter temperature-three-quarters tenge-sign tent tent-arrow-down-to-line tent-arrow-left-right tent-arrow-turn-left tent-arrows-down tents terminal text-height text-slash text-width thermometer thumbs-down thumbs-up thumbtack thumbtack-slash ticket ticket-simple timeline toggle-off toggle-on toilet toilet-paper toilet-paper-slash toilet-portable toilets-portable toolbox tooth torii-gate tornado tower-broadcast tower-cell tower-observation tractor trademark traffic-light trailer train train-subway train-tram transgender trash trash-arrow-up trash-can trash-can-arrow-up tree tree-city triangle-exclamation trophy trowel trowel-bricks truck truck-arrow-right truck-droplet truck-fast truck-field truck-field-un truck-front truck-medical truck-monster truck-moving truck-pickup truck-plane truck-ramp-box tty turkish-lira-sign turn-down turn-up tv umbrella umbrella-beach underline universal-access unlock unlock-keyhole up-down up-down-left-right up-long up-right-and-down-left-from-center up-right-from-square upload user user-astronaut user-check user-clock user-doctor user-gear user-graduate user-group user-injured user-large user-large-slash user-lock user-minus user-ninja user-nurse user-pen user-plus user-secret user-shield user-slash user-tag user-tie user-xmark users users-between-lines users-gear users-line users-rays users-rectangle users-slash users-viewfinder utensils van-shuttle vault vector-square venus venus-double venus-mars vest vest-patches vial vial-circle-check vial-virus vials video video-slash vihara virus virus-covid virus-covid-slash virus-slash viruses voicemail volcano volleyball volume-high volume-low volume-off volume-xmark vr-cardboard walkie-talkie wallet wand-magic wand-magic-sparkles wand-sparkles warehouse water water-ladder wave-square web-awesome weight-hanging weight-scale wheat-awn wheat-awn-circle-exclamation wheelchair wheelchair-move whiskey-glass wifi wind window-maximize window-minimize window-restore wine-bottle wine-glass wine-glass-empty won-sign worm wrench x-ray xmark xmarks-lines yen-sign yin-yang',
    regular: 'address-book address-card bell bell-slash bookmark building calendar calendar-check calendar-days calendar-minus calendar-plus calendar-xmark chart-bar chess-bishop chess-king chess-knight chess-pawn chess-queen chess-rook circle circle-check circle-dot circle-down circle-left circle-pause circle-play circle-question circle-right circle-stop circle-up circle-user circle-xmark clipboard clock clone closed-captioning comment comment-dots comments compass copy copyright credit-card envelope envelope-open eye eye-slash face-angry face-dizzy face-flushed face-frown face-frown-open face-grimace face-grin face-grin-beam face-grin-beam-sweat face-grin-hearts face-grin-squint face-grin-squint-tears face-grin-stars face-grin-tears face-grin-tongue face-grin-tongue-squint face-grin-tongue-wink face-grin-wide face-grin-wink face-kiss face-kiss-beam face-kiss-wink-heart face-laugh face-laugh-beam face-laugh-squint face-laugh-wink face-meh face-meh-blank face-rolling-eyes face-sad-cry face-sad-tear face-smile face-smile-beam face-smile-wink face-surprise face-tired file file-audio file-code file-excel file-image file-lines file-pdf file-powerpoint file-video file-word file-zipper flag floppy-disk folder folder-closed folder-open font-awesome futbol gem hand hand-back-fist hand-lizard hand-peace hand-point-down hand-point-left hand-point-right hand-point-up hand-pointer hand-scissors hand-spock handshake hard-drive heart hospital hourglass hourglass-half id-badge id-card image images keyboard lemon life-ring lightbulb map message money-bill-1 moon newspaper notdef note-sticky object-group object-ungroup paper-plane paste pen-to-square rectangle-list rectangle-xmark registered share-from-square snowflake square square-caret-down square-caret-left square-caret-right square-caret-up square-check square-full square-minus square-plus star star-half star-half-stroke sun thumbs-down thumbs-up trash-can user window-maximize window-minimize window-restore',
    brands: '42-group 500px accessible-icon accusoft adn adversal affiliatetheme airbnb algolia alipay amazon amazon-pay amilia android angellist angrycreative angular app-store app-store-ios apper apple apple-pay artstation asymmetrik atlassian audible autoprefixer avianex aviato aws bandcamp battle-net behance bilibili bimobject bitbucket bitcoin bity black-tie blackberry blogger blogger-b bluesky bluetooth bluetooth-b bootstrap bots brave brave-reverse btc buffer buromobelexperte buy-n-large buysellads canadian-maple-leaf cc-amazon-pay cc-amex cc-apple-pay cc-diners-club cc-discover cc-jcb cc-mastercard cc-paypal cc-stripe cc-visa centercode centos chrome chromecast cloudflare cloudscale cloudsmith cloudversify cmplid codepen codiepie confluence connectdevelop contao cotton-bureau cpanel creative-commons creative-commons-by creative-commons-nc creative-commons-nc-eu creative-commons-nc-jp creative-commons-nd creative-commons-pd creative-commons-pd-alt creative-commons-remix creative-commons-sa creative-commons-sampling creative-commons-sampling-plus creative-commons-share creative-commons-zero critical-role css css3 css3-alt cuttlefish d-and-d d-and-d-beyond dailymotion dart-lang dashcube debian deezer delicious deploydog deskpro dev deviantart dhl diaspora digg digital-ocean discord discourse dochub docker draft2digital dribbble dropbox drupal dyalog earlybirds ebay edge edge-legacy elementor ello ember empire envira erlang ethereum etsy evernote expeditedssl facebook facebook-f facebook-messenger fantasy-flight-games fedex fedora figma files-pinwheel firefox firefox-browser first-order first-order-alt firstdraft flickr flipboard flutter fly font-awesome fonticons fonticons-fi fort-awesome fort-awesome-alt forumbee foursquare free-code-camp freebsd fulcrum galactic-republic galactic-senate get-pocket gg gg-circle git git-alt github github-alt gitkraken gitlab gitter glide glide-g gofore golang goodreads goodreads-g google google-drive google-pay google-play google-plus google-plus-g google-scholar google-wallet gratipay grav gripfire grunt guilded gulp hacker-news hackerrank hashnode hips hire-a-helper hive hooli hornbill hotjar houzz html5 hubspot ideal imdb instagram instalod intercom internet-explorer invision ioxhost itch-io itunes itunes-note java jedi-order jenkins jira joget joomla js jsfiddle jxl kaggle keybase keycdn kickstarter kickstarter-k korvue laravel lastfm leanpub less letterboxd line linkedin linkedin-in linode linux lyft magento mailchimp mandalorian markdown mastodon maxcdn mdb medapps medium medrt meetup megaport mendeley meta microblog microsoft mintbit mix mixcloud mixer mizuni modx monero napster neos nfc-directional nfc-symbol nimblr node node-js notdef npm ns8 nutritionix octopus-deploy odnoklassniki odysee old-republic opencart openid opensuse opera optin-monster orcid osi padlet page4 pagelines palfed patreon paypal perbyte periscope phabricator phoenix-framework phoenix-squadron php pied-piper pied-piper-alt pied-piper-hat pied-piper-pp pinterest pinterest-p pix pixiv playstation product-hunt pushed python qq quinscape quora r-project raspberry-pi ravelry react reacteurope readme rebel red-river reddit reddit-alien redhat renren replyd researchgate resolving rev rocketchat rockrms rust safari salesforce sass schlix screenpal scribd searchengin sellcast sellsy servicestack shirtsinbulk shoelace shopify shopware signal-messenger simplybuilt sistrix sith sitrox sketch skyatlas skype slack slideshare snapchat soundcloud sourcetree space-awesome speakap speaker-deck spotify square-behance square-bluesky square-dribbble square-facebook square-font-awesome square-font-awesome-stroke square-git square-github square-gitlab square-google-plus square-hacker-news square-instagram square-js square-lastfm square-letterboxd square-odnoklassniki square-pied-piper square-pinterest square-reddit square-snapchat square-steam square-threads square-tumblr square-twitter square-upwork square-viadeo square-vimeo square-web-awesome square-web-awesome-stroke square-whatsapp square-x-twitter square-xing square-youtube squarespace stack-exchange stack-overflow stackpath staylinked steam steam-symbol sticker-mule strava stripe stripe-s stubber studiovinari stumbleupon stumbleupon-circle superpowers supple suse swift symfony teamspeak telegram tencent-weibo the-red-yeti themeco themeisle think-peaks threads tiktok trade-federation trello tumblr twitch twitter typo3 uber ubuntu uikit umbraco uncharted uniregistry unity unsplash untappd ups upwork usb usps ussunnah vaadin viacoin viadeo viber vimeo vimeo-v vine vk vnv vuejs watchman-monitoring waze web-awesome webflow weebly weibo weixin whatsapp whmcs wikipedia-w windows wirsindhandwerk wix wizards-of-the-coast wodu wolf-pack-battalion wordpress wordpress-simple wpbeginner wpexplorer wpforms wpressr x-twitter xbox xing y-combinator yahoo yammer yandex yandex-international yarn yelp yoast youtube zhihu',
  };
  const POPULAR = { solid: 'house envelope phone mobile-screen location-dot map clock calendar-days user users address-card comments comment headset circle-info circle-question magnifying-glass star heart thumbs-up award trophy medal certificate shield-halved lock key check circle-check xmark arrow-right arrow-up download upload file file-pdf folder image images camera video music play microphone book graduation-cap lightbulb rocket bolt gear wrench screwdriver-wrench hammer paintbrush palette pen pen-nib code laptop desktop mobile wifi cloud database server chart-line chart-column chart-pie bullseye handshake briefcase building store cart-shopping bag-shopping tag tags gift truck box euro-sign credit-card money-bill leaf tree seedling sun snowflake fire water mountain-sun plane car bicycle train utensils mug-hot wine-glass bed dumbbell heart-pulse stethoscope hospital paw baby church globe language flag bell share-nodes link qrcode print newspaper quote-left', brands: 'facebook instagram youtube linkedin xing whatsapp tiktok x-twitter pinterest github joomla' };
  // German search words → parts of the English icon names
  const WORDS = {"haus": "house", "startseite": "house", "telefon": "phone", "handy": "mobile", "mail": "envelope", "e-mail": "envelope", "brief": "envelope", "post": "envelope", "karte": "map credit-card address-card", "ort": "location", "standort": "location", "adresse": "location address", "uhr": "clock", "zeit": "clock hourglass stopwatch", "kalender": "calendar", "termin": "calendar", "person": "user person", "benutzer": "user", "leute": "users people", "team": "users people", "kunde": "user handshake", "gespräch": "comment", "chat": "comment", "sprechblase": "comment", "hilfe": "question headset life-ring", "info": "info", "frage": "question", "suche": "magnifying", "lupe": "magnifying", "stern": "star", "herz": "heart", "daumen": "thumbs", "pokal": "trophy", "preis": "award tag money trophy", "medaille": "medal", "auszeichnung": "award medal", "schild": "shield", "sicherheit": "shield lock", "schloss": "lock", "schlüssel": "key", "haken": "check", "pfeil": "arrow", "kreuz": "xmark cross", "herunterladen": "download", "hochladen": "upload", "datei": "file", "ordner": "folder", "bild": "image", "foto": "camera image", "kamera": "camera", "film": "film video", "musik": "music", "mikrofon": "microphone", "buch": "book", "schule": "school graduation", "bildung": "graduation book", "idee": "lightbulb", "lampe": "lightbulb", "licht": "lightbulb sun", "rakete": "rocket", "blitz": "bolt", "zahnrad": "gear", "einstellung": "gear sliders", "werkzeug": "wrench screwdriver hammer toolbox", "hammer": "hammer", "pinsel": "brush", "farbe": "palette paint", "stift": "pen pencil", "computer": "computer desktop laptop", "rechner": "calculator computer", "wolke": "cloud", "diagramm": "chart", "statistik": "chart", "ziel": "bullseye", "hand": "hand", "handschlag": "handshake", "koffer": "briefcase suitcase", "firma": "building", "gebäude": "building", "büro": "building", "laden": "store shop", "geschäft": "store shop briefcase", "einkauf": "cart bag", "warenkorb": "cart", "tasche": "bag", "geschenk": "gift", "lieferung": "truck", "lkw": "truck", "paket": "box", "geld": "money euro coins", "bezahlen": "credit-card money", "baum": "tree", "blatt": "leaf", "pflanze": "seedling leaf", "natur": "tree leaf", "sonne": "sun", "schnee": "snow", "feuer": "fire", "wasser": "water droplet", "berg": "mountain", "flugzeug": "plane", "auto": "car", "fahrrad": "bicycle", "zug": "train", "schiff": "ship", "reise": "plane suitcase", "essen": "utensils burger pizza", "kaffee": "mug", "wein": "wine", "bett": "bed", "hotel": "hotel bed", "sport": "dumbbell football running", "gesundheit": "heart-pulse hospital", "arzt": "doctor stethoscope", "krankenhaus": "hospital", "zahn": "tooth", "tier": "paw dog cat", "hund": "dog", "katze": "cat", "baby": "baby", "kind": "child baby", "kirche": "church", "welt": "globe earth", "sprache": "language", "fahne": "flag", "flagge": "flag", "glocke": "bell", "teilen": "share", "verknüpfung": "link", "drucken": "print", "drucker": "print", "zeitung": "newspaper", "nachricht": "newspaper message envelope", "zitat": "quote", "warnung": "warning exclamation", "verbot": "ban", "auge": "eye", "müll": "trash", "garten": "seedling tree", "küche": "kitchen utensils", "bau": "hammer helmet", "recht": "scale gavel", "recycling": "recycle"};

  const text = (key) => Joomla.Text._('COM_JSPROCKET_ICONS_' + key);
  const list = (style, names = ICONS[style]) => names.split(' ').map((name) => ({ name, value: `fa-${style} fa-${name}` }));
  const groups = {
    POPULAR: () => [...list('solid', POPULAR.solid), ...list('brands', POPULAR.brands)],
    SOLID: () => list('solid'),
    REGULAR: () => list('regular'),
    BRANDS: () => list('brands'),
  };
  let dialog = null;
  let field = null;
  let group = 'POPULAR';

  const el = (tag, className, content = '') => {
    const node = document.createElement(tag);
    node.className = className;
    node.textContent = content;

    if (tag === 'button') {
      node.type = 'button';
    }

    return node;
  };

  const update = (input) => {
    const box = input.nextElementSibling;
    const value = /^[a-z0-9 _-]+$/i.test(input.value.trim()) ? input.value.trim() : '';

    box.querySelector('.jps-iconfield-preview').replaceChildren(el('span', value));
    box.querySelector('.jps-iconfield-choose').textContent = text(value ? 'CHANGE' : 'CHOOSE');
    box.querySelector('.jps-iconfield-clear').hidden = !value;
  };

  const set = (input, value) => {
    input.value = value;
    input.dispatchEvent(new Event('change', { bubbles: true }));
    update(input);
  };

  const render = () => {
    const query = dialog.querySelector('input').value.toLowerCase().trim();
    const words = query.split(/\s+/).filter(Boolean);
    // A search looks through all icons. A German word also finds the names it stands for.
    const matches = (name, word) => name.includes(word)
      || (word.length > 2 && Object.keys(WORDS).some((key) => key.startsWith(word) && WORDS[key].split(' ').some((part) => `-${name}`.includes(`-${part}`))));
    const icons = words.length
      ? ['SOLID', 'REGULAR', 'BRANDS'].flatMap((key) => groups[key]()).filter(({ name }) => words.every((word) => matches(name, word)))
      : groups[group]();

    dialog.querySelectorAll('[data-group]').forEach((button) => {
      const active = !words.length && button.dataset.group === group;

      button.classList.toggle('active', active);
      button.setAttribute('aria-pressed', String(active));
    });

    dialog.querySelector('.jps-icons-grid').replaceChildren(...icons.map(({ name, value }) => {
      const button = el('button', 'jps-icons-item' + (value === field.value.trim() ? ' is-selected' : ''));

      button.dataset.icon = value;
      button.title = name;
      button.setAttribute('aria-label', name);
      button.append(el('span', value));

      return button;
    }));
    dialog.querySelector('.jps-icons-status').textContent = icons.length ? '' : text('EMPTY');
  };

  const build = () => {
    dialog = el('dialog', 'jps-icons');
    dialog.setAttribute('aria-label', text('CHOOSE'));

    const search = el('input', 'form-control');
    search.type = 'search';
    search.placeholder = text('SEARCH');
    search.setAttribute('aria-label', text('SEARCH'));

    const close = el('button', 'btn-close');
    close.setAttribute('aria-label', Joomla.Text._('JCLOSE'));

    const head = el('div', 'jps-icons-head');
    head.append(search, close);

    const tabs = el('div', 'btn-group jps-icons-tabs');
    Object.keys(groups).forEach((key) => {
      const tab = el('button', 'btn btn-outline-primary', text(key));
      tab.dataset.group = key;
      tabs.append(tab);
    });

    const status = el('p', 'jps-icons-status');
    status.setAttribute('aria-live', 'polite');
    dialog.append(head, tabs, status, el('div', 'jps-icons-grid'));
    document.body.append(dialog);

    search.addEventListener('input', render);
    search.addEventListener('keydown', (event) => {
      if (event.key === 'Enter') {
        event.preventDefault();
      }
    });
    dialog.addEventListener('click', (event) => {
      const tab = event.target.closest('[data-group]');
      const icon = event.target.closest('[data-icon]');

      if (tab) {
        group = tab.dataset.group;
        search.value = '';
        render();
      } else if (icon) {
        set(field, icon.dataset.icon);
        dialog.close();
      } else if (event.target === dialog || event.target === close) {
        dialog.close();
      }
    });
  };

  const enhance = (root) => root.querySelectorAll('input.jps-icon-field').forEach((input) => {
    // Rows added later are copies: they may already contain the buttons of their template
    if (input.nextElementSibling?.classList.contains('jps-iconfield')) {
      input.nextElementSibling.remove();
    }

    const box = el('div', 'jps-iconfield');
    const preview = el('span', 'jps-iconfield-preview');
    const choose = el('button', 'btn btn-primary jps-iconfield-choose');
    const clear = el('button', 'btn btn-outline-secondary jps-iconfield-clear', text('CLEAR'));

    preview.setAttribute('aria-hidden', 'true');
    box.append(preview, choose, clear);
    input.hidden = true;
    input.after(box);
    update(input);

    preview.addEventListener('click', () => choose.click());
    clear.addEventListener('click', () => set(input, ''));
    choose.addEventListener('click', () => {
      field = input;

      if (!dialog) {
        build();
      }

      dialog.querySelector('input').value = '';
      render();
      dialog.showModal();
      dialog.querySelector('.is-selected')?.scrollIntoView({ block: 'center' });
    });
  });

  const start = () => enhance(document);

  document.readyState === 'loading' ? document.addEventListener('DOMContentLoaded', start) : start();
  document.addEventListener('subform-row-add', (event) => enhance(event.detail.row));
})();
