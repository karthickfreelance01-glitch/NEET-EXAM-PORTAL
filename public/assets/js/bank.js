/* Sample question bank for the static UI: about 50 questions per subject, so the
   question picker and the exam page can show a full 45 + 45 + 90 paper.
   Load it after app.js:  @push('scripts') <script src="…/bank.js"></script>  */
(function () {
  const NEET = window.NEET;
  const n = x => String(+x.toFixed(2)).replace('-', '−');
  const seen = arr => arr.filter((v, i) => arr.indexOf(v) === i);

  /* numeric(topic, difficulty, [params…], p => [text, answer, unit, [wrong answers], working]) */
  const numeric = (topic, diff, params, f) => params.map((p, i) => {
    const [text, ans, unit, wrong, exp] = f(...p);
    const fmt = v => typeof v === 'number' ? n(v) + (unit ? ' ' + unit : '') : v;
    const others = seen(wrong.concat([ans * 4, ans * 3, ans * 5, ans + 7]).map(fmt)).filter(v => v !== fmt(ans)).slice(0, 3);
    return { topic, diff, text, right: fmt(ans), others, exp };
  });
  /* pairs(topic, difficulty, stem with {}, [[what fills {}, answer]…]); wrong options are the other answers of the group */
  const pairs = (topic, diff, stem, list, exp) => list.map(([key, ans], i) => {
    const pool = seen(list.map(x => x[1])).filter(a => a !== ans);
    const others = [0, 1, 2].map(k => pool[(i + k) % pool.length]);
    return { topic, diff, text: stem.replace('{}', key), right: ans, others, exp: exp ? exp(key, ans) : stem.replace('{}', key).replace(/:$/, '') + ' ' + ans + '.' };
  });

  /* Question images are drawn as SVG */
  const T = (x, y, t, a = 'middle') => `<text x="${x}" y="${y}" text-anchor="${a}" font-family="Inter,sans-serif" font-size="15" fill="#17243A">${t}</text>`;
  const zig = (x, y) => `<path d="M${x} ${y}h14l6-10 12 20 12-20 12 20 12-20 6 10h14" fill="none" stroke="#071D3B" stroke-width="2.5" stroke-linejoin="round"/>`;
  const parallel = (a, b) => `<svg viewBox="0 0 380 170" role="img" aria-label="Resistors of ${a} ohm and ${b} ohm joined in parallel between A and B"><g fill="none" stroke="#071D3B" stroke-width="2.5"><path d="M30 85h86M264 85h86M116 85V45h30M116 85v40h30M264 85V45h-30M264 85v40h-30"/></g>${zig(146, 45)}${zig(146, 125)}<circle cx="30" cy="85" r="5" fill="#E5A323"/><circle cx="350" cy="85" r="5" fill="#E5A323"/>${T(30, 68, 'A')}${T(350, 68, 'B')}${T(190, 26, a + ' Ω')}${T(190, 156, b + ' Ω')}</svg>`;
  const lenses = (a, b) => `<svg viewBox="0 0 380 190" role="img" aria-label="A convex lens and a concave lens in contact"><path d="M20 95h340" stroke="#94A3B8" stroke-width="1.5" stroke-dasharray="6 5"/><path d="M168 20q36 75 0 150q-36-75 0-150z" fill="#E5EFFA" stroke="#071D3B" stroke-width="2.5"/><path d="M188 20h36q-22 75 0 150h-36q22-75 0-150z" fill="#FDF4DF" stroke="#071D3B" stroke-width="2.5"/><g stroke="#E5A323" stroke-width="2" fill="none"><path d="M24 58h132M24 132h132"/></g>${T(96, 184, 'f = ' + a + ' cm')}${T(290, 184, 'f = −' + b + ' cm')}</svg>`;
  const IMG = { par: /^Two resistors of (\S+) Ω and (\S+) Ω/, len: /^A convex lens of focal length (\S+) cm is placed in contact with a concave lens of focal length (\S+) cm/ };
  const image = t => { let m; return (m = t.match(IMG.par)) ? parallel(m[1], m[2]) : (m = t.match(IMG.len)) ? lenses(m[1], m[2]) : null; };

  const G = {
    Physics: [
      numeric('Laws of Motion', 'Easy', [[2, 3], [5, 4], [8, 2.5], [12, 1.5], [0.5, 6]], (m, a) => [`A net force acts on a body of mass ${m} kg and produces an acceleration of ${a} m s⁻². The force is:`, m * a, 'N', [m + a, m / a, m * a * 2], `F = ma = ${m} × ${a}`]),
      numeric('Kinematics', 'Easy', [[2, 5], [4, 3], [3, 6], [5, 4], [6, 10]], (a, t) => [`A car starts from rest and accelerates uniformly at ${a} m s⁻². The distance it covers in ${t} s is:`, a * t * t / 2, 'm', [a * t, a * t * t, a * t / 2], 's = ½at²']),
      numeric('Kinematics', 'Easy', [[5, 2, 4], [10, 3, 5], [8, 4, 2], [12, 1.5, 6], [20, 2.5, 4]], (u, a, t) => [`A particle moving at ${u} m s⁻¹ accelerates uniformly at ${a} m s⁻² for ${t} s. Its final velocity is:`, u + a * t, 'm s⁻¹', [a * t, u * t, u + a + t], 'v = u + at']),
      numeric('Work, Energy & Power', 'Medium', [[2, 10], [4, 5], [1, 20], [3, 8], [0.5, 12]], (m, v) => [`The kinetic energy of a body of mass ${m} kg moving at ${v} m s⁻¹ is:`, m * v * v / 2, 'J', [m * v, m * v * v, m * v / 2], 'K = ½mv²']),
      numeric('Current Electricity', 'Easy', [[12, 4], [24, 8], [6, 1.5], [9, 3], [230, 46]], (V, R) => [`A potential difference of ${V} V is applied across a resistance of ${R} Ω. The current through it is:`, V / R, 'A', [V * R, V + R, V - R], 'I = V/R']),
      numeric('Current Electricity', 'Medium', [[6, 3], [12, 4], [20, 5], [10, 10], [30, 6]], (a, b) => [`Two resistors of ${a} Ω and ${b} Ω are connected in parallel. Their equivalent resistance is:`, a * b / (a + b), 'Ω', [a + b, a * b, (a + b) / 2], 'R = R₁R₂/(R₁ + R₂)']),
      numeric('Optics', 'Medium', [[25], [50], [20], [40], [10]], f => [`The power of a convex lens of focal length ${f} cm is:`, 100 / f, 'D', [f / 100, f, -100 / f], 'P = 1/f, with f in metres']),
      numeric('Optics', 'Hard', [[20, 30], [10, 15], [30, 60], [15, 45], [24, 40]], (a, b) => [`A convex lens of focal length ${a} cm is placed in contact with a concave lens of focal length ${b} cm. The focal length of the combination is:`, a * b / (b - a), 'cm', [a * b / (a + b), a + b, -a * b / (b - a)], '1/F = 1/f₁ − 1/f₂']),
      numeric('Oscillations & Waves', 'Medium', [[500, 0.68], [256, 1.3], [1000, 0.34], [200, 1.7], [440, 0.75]], (f, l) => [`A sound wave has a frequency of ${f} Hz and a wavelength of ${l} m. Its speed is:`, f * l, 'm s⁻¹', [f / l, f + l, f * l / 2], 'v = fλ']),
      numeric('Thermodynamics', 'Hard', [[500, 300], [400, 300], [600, 300], [800, 400], [1000, 250]], (h, c) => [`The efficiency of a Carnot engine working between ${h} K and ${c} K is:`, (1 - c / h) * 100, '%', [c / h * 100, (h / c - 1) * 100, 12], 'η = 1 − T₂/T₁']),
      pairs('Units & Measurements', 'Easy', 'The SI unit of {} is:', [['electrical resistivity', 'ohm metre'], ['magnetic flux', 'weber'], ['capacitance', 'farad'], ['inductance', 'henry'], ['magnetic field', 'tesla']]),
    ],
    Chemistry: [
      numeric('Basic Concepts', 'Easy', [[36, 'water (H₂O)', 18], [22, 'carbon dioxide (CO₂)', 44], [20, 'sodium hydroxide (NaOH)', 40], [25, 'calcium carbonate (CaCO₃)', 100], [51, 'ammonia (NH₃)', 17]], (g, s, M) => [`The number of moles in ${g} g of ${s} is (molar mass ${M} g mol⁻¹):`, g / M, 'mol', [M / g, g * M, g / M * 2], 'n = mass / molar mass']),
      numeric('States of Matter', 'Easy', [[2], [0.5], [3], [1.5], [0.25]], m => [`The volume occupied by ${m} mol of an ideal gas at 273 K and 1 atm is:`, m * 22.4, 'L', [22.4, m * 11.2, m * 24.5], 'V = n × 22.4 L']),
      numeric('Equilibrium', 'Medium', [['0.1', 1], ['0.01', 2], ['0.001', 3], ['0.0001', 4]], (c, p) => [`The pH of a ${c} M solution of HCl at 298 K is:`, p, '', [14 - p, 7, p + 1], 'pH = −log[H⁺]']),
      numeric('Atomic Structure', 'Easy', [['¹⁴₆C', 14, 6], ['¹⁸₈O', 18, 8], ['²³₁₁Na', 23, 11], ['³⁷₁₇Cl', 37, 17], ['²³⁵₉₂U', 235, 92]], (s, A, Z) => [`The number of neutrons in ${s} is:`, A - Z, '', [Z, A, A + Z], 'Neutrons = A − Z']),
      pairs('Redox Reactions', 'Medium', 'The oxidation number of {} is:', [['Mn in KMnO₄', '+7'], ['Cr in K₂Cr₂O₇', '+6'], ['N in HNO₃', '+5'], ['Fe in Fe₂O₃', '+3'], ['C in CO', '+2'], ['S in H₂S', '−2']]),
      pairs('Chemical Bonding', 'Medium', 'The hybridisation of {} is:', [['carbon in methane (CH₄)', 'sp³'], ['carbon in ethene (C₂H₄)', 'sp²'], ['carbon in ethyne (C₂H₂)', 'sp'], ['phosphorus in PCl₅', 'sp³d'], ['sulphur in SF₆', 'sp³d²']]),
      pairs('Chemical Bonding', 'Medium', 'The shape of the {} molecule is:', [['H₂O', 'Bent'], ['NH₃', 'Trigonal pyramidal'], ['BF₃', 'Trigonal planar'], ['CO₂', 'Linear'], ['CCl₄', 'Tetrahedral'], ['SF₆', 'Octahedral']]),
      pairs('Organic Chemistry', 'Easy', 'The functional group present in {} is:', [['ethanol', 'Hydroxyl (–OH)'], ['ethanoic acid', 'Carboxyl (–COOH)'], ['propanone', 'Ketone (>C=O)'], ['ethanal', 'Aldehyde (–CHO)'], ['ethylamine', 'Amino (–NH₂)']]),
      pairs('Organic Chemistry', 'Easy', 'The IUPAC name of {} is:', [['CH₃CH₂OH', 'Ethanol'], ['CH₃COOH', 'Ethanoic acid'], ['CH₃COCH₃', 'Propanone'], ['HCHO', 'Methanal'], ['CH₃OCH₃', 'Methoxymethane']]),
      pairs('s-Block Elements', 'Easy', 'The common name of {} is:', [['NaHCO₃', 'Baking soda'], ['Na₂CO₃·10H₂O', 'Washing soda'], ['CaO', 'Quicklime'], ['Ca(OH)₂', 'Slaked lime'], ['CaSO₄·½H₂O', 'Plaster of Paris']]),
    ],
    Botany: [
      pairs('Plant Physiology', 'Medium', 'The plant hormone that {} is:', [['speeds up the ripening of fruits', 'Ethylene'], ['causes bolting in rosette plants', 'Gibberellin'], ['promotes cell division', 'Cytokinin'], ['closes stomata during water stress', 'Abscisic acid'], ['causes apical dominance', 'Auxin']]),
      pairs('Cell Biology', 'Easy', 'The cell organelle {} is the:', [['known as the powerhouse of the cell', 'Mitochondrion'], ['in which photosynthesis takes place', 'Chloroplast'], ['on which proteins are made', 'Ribosome'], ['that holds hydrolytic enzymes and is called the suicidal bag', 'Lysosome'], ['that modifies and packages proteins for secretion', 'Golgi apparatus'], ['that contains chromatin', 'Nucleus']]),
      pairs('Cell Division', 'Easy', 'The stage of mitosis in which {} is:', [['chromosomes line up at the equator', 'Metaphase'], ['sister chromatids move to opposite poles', 'Anaphase'], ['the nuclear envelope forms again', 'Telophase'], ['chromatin condenses into visible chromosomes', 'Prophase']]),
      pairs('Cell Division', 'Hard', 'The substage of prophase I of meiosis in which {} is:', [['homologous chromosomes pair up (synapsis)', 'Zygotene'], ['crossing over takes place', 'Pachytene'], ['the synaptonemal complex dissolves and chiasmata become visible', 'Diplotene'], ['chiasmata move to the ends of the chromosomes', 'Diakinesis'], ['chromosomes first appear as thin threads', 'Leptotene']]),
      pairs('Morphology of Plants', 'Medium', 'The type of placentation found in {} is:', [['pea', 'Marginal'], ['China rose', 'Axile'], ['mustard', 'Parietal'], ['Dianthus', 'Free central'], ['sunflower', 'Basal']]),
      pairs('Plant Kingdom', 'Easy', 'The plant {} belongs to the group:', [['Funaria', 'Bryophytes'], ['Spirogyra', 'Algae'], ['Selaginella', 'Pteridophytes'], ['Cycas', 'Gymnosperms'], ['mustard', 'Angiosperms']]),
      pairs('Genetics', 'Medium', 'The ratio obtained in a {} is:', [['monohybrid cross (F₂ phenotypes)', '3 : 1'], ['monohybrid cross (F₂ genotypes)', '1 : 2 : 1'], ['dihybrid cross (F₂ phenotypes)', '9 : 3 : 3 : 1'], ['dihybrid test cross', '1 : 1 : 1 : 1'], ['monohybrid test cross', '1 : 1']]),
      pairs('Mineral Nutrition', 'Hard', 'The mineral element {} is:', [['at the centre of the chlorophyll molecule', 'Magnesium'], ['present in the amino acids cysteine and methionine', 'Sulphur'], ['needed for splitting water in photosynthesis', 'Manganese'], ['that controls the opening and closing of stomata', 'Potassium'], ['needed for pollen germination', 'Boron'], ['found with iron in the enzyme nitrogenase', 'Molybdenum']]),
      pairs('Photosynthesis & Respiration', 'Medium', 'In a plant cell, {} takes place in the:', [['glycolysis', 'Cytoplasm'], ['the Krebs cycle', 'Mitochondrial matrix'], ['electron transport of respiration', 'Inner mitochondrial membrane'], ['the Calvin cycle', 'Stroma of the chloroplast'], ['the light reaction', 'Thylakoid membrane']]),
      pairs('Ecology', 'Easy', 'The interaction between two species in which {} is called:', [['both benefit', 'Mutualism'], ['both are harmed', 'Competition'], ['one benefits and the other is harmed by living on or in it', 'Parasitism'], ['one benefits and the other is unaffected', 'Commensalism'], ['one is harmed and the other is unaffected', 'Amensalism']]),
    ],
    Zoology: [
      pairs('Endocrine System', 'Medium', 'The hormone that {} is:', [['lowers blood glucose', 'Insulin'], ['raises blood glucose by breaking down liver glycogen', 'Glucagon'], ['regulates the basal metabolic rate', 'Thyroxine'], ['increases water reabsorption in the kidney tubules', 'Vasopressin (ADH)'], ['raises the calcium level of blood', 'Parathyroid hormone'], ['triggers ovulation', 'Luteinising hormone']]),
      pairs('Human Health', 'Easy', 'The disease caused by a deficiency of {} is:', [['vitamin A', 'Night blindness'], ['vitamin B₁', 'Beriberi'], ['vitamin C', 'Scurvy'], ['vitamin D', 'Rickets'], ['iodine', 'Goitre']]),
      pairs('Human Health', 'Medium', 'The organism that causes {} is:', [['malaria', 'Plasmodium'], ['typhoid', 'Salmonella typhi'], ['amoebic dysentery', 'Entamoeba histolytica'], ['ringworm', 'Microsporum'], ['elephantiasis', 'Wuchereria bancrofti'], ['pneumonia', 'Streptococcus pneumoniae']]),
      pairs('Animal Kingdom', 'Easy', 'The animal {} belongs to the phylum:', [['Sycon', 'Porifera'], ['Hydra', 'Coelenterata (Cnidaria)'], ['tapeworm', 'Platyhelminthes'], ['Ascaris', 'Aschelminthes'], ['earthworm', 'Annelida'], ['starfish', 'Echinodermata'], ['Pila', 'Mollusca']]),
      pairs('Digestion', 'Easy', 'The enzyme that {} is:', [['starts the digestion of starch in the mouth', 'Salivary amylase'], ['digests proteins in the stomach', 'Pepsin'], ['digests fats in the small intestine', 'Lipase'], ['splits lactose into glucose and galactose', 'Lactase'], ['splits sucrose into glucose and fructose', 'Sucrase']]),
      pairs('Excretion', 'Medium', 'The excretory organs of the {} are:', [['cockroach', 'Malpighian tubules'], ['earthworm', 'Nephridia'], ['flatworm Planaria', 'Flame cells'], ['prawn', 'Antennal (green) glands'], ['frog', 'Kidneys']]),
      pairs('Circulation', 'Medium', 'The part of the human heart that {} is the:', [['acts as the pacemaker', 'SA node'], ['guards the opening between the left atrium and the left ventricle', 'Bicuspid (mitral) valve'], ['guards the opening between the right atrium and the right ventricle', 'Tricuspid valve'], ['carries impulses from the AV node to the ventricles', 'Bundle of His'], ['stops blood flowing back from the aorta', 'Semilunar valve']]),
      pairs('Locomotion & Movement', 'Medium', 'The joint {} is an example of a:', [['of the shoulder', 'Ball and socket joint'], ['of the knee', 'Hinge joint'], ['between the atlas and the axis', 'Pivot joint'], ['between the carpals', 'Gliding joint'], ['at the base of the thumb', 'Saddle joint']]),
      pairs('Neural Control', 'Hard', 'The part of the human brain that {} is the:', [['maintains posture and balance', 'Cerebellum'], ['controls breathing and heartbeat', 'Medulla oblongata'], ['controls body temperature and hunger', 'Hypothalamus'], ['is responsible for memory and intelligence', 'Cerebrum']]),
      pairs('Animal Tissues', 'Hard', 'The epithelium that lines {} is:', [['the air sacs of the lungs', 'Simple squamous epithelium'], ['the tubules of the nephron', 'Cuboidal epithelium'], ['the stomach and intestine', 'Columnar epithelium'], ['the bronchioles and fallopian tubes', 'Ciliated epithelium'], ['the moist surface of the mouth cavity', 'Compound (stratified) epithelium']]),
    ]
  };

  const BASE = { Physics: 1000, Chemistry: 2000, Botany: 3000, Zoology: 4000 };
  NEET.questions = [];
  Object.entries(G).forEach(([sub, groups]) => {
    // take one question from each group in turn, so neighbours are never the same type
    const mixed = [];
    for (let i = 0; groups.some(g => g[i]); i++) groups.forEach(g => g[i] && mixed.push(g[i]));
    mixed.forEach((q, i) => {
      const ans = (i * 7 + sub.length) % 4, opts = q.others.slice(0, 3);
      opts.splice(ans, 0, q.right);
      NEET.questions.push({ id: 'Q-' + (BASE[sub] + i + 1), sub, topic: q.topic, diff: q.diff, text: q.text, img: image(q.text), opts, ans, pos: 4, neg: 1, exp: q.exp,
        status: i % 17 === 16 ? 'Inactive' : 'Active' });
    });
  });
  /* Questions with an image file. They are not part of any sample examination. */
  [['Physics', 'Current Electricity', 'Medium', 'physics-resistor-network.png', 'The equivalent resistance between A and B in the circuit is:', ['13 Ω', '6 Ω', '9 Ω', '4 Ω'], 1, '6 Ω and 3 Ω in parallel give 2 Ω. With 4 Ω in series, the total is 6 Ω.'],
   ['Chemistry', 'Chemical Kinetics', 'Medium', 'chemistry-energy-profile.png', 'The activation energy of the forward reaction shown in the figure is:', ['120 kJ mol⁻¹', '100 kJ mol⁻¹', '80 kJ mol⁻¹', '20 kJ mol⁻¹'], 2, 'Activation energy = 120 − 40 = 80 kJ mol⁻¹'],
   ['Botany', 'Cell Division', 'Easy', 'botany-cell-division-stage.png', 'The stage of mitosis shown in the figure is:', ['Prophase', 'Anaphase', 'Telophase', 'Metaphase'], 3, 'The chromosomes are lined up at the equator of the cell, so it is metaphase.'],
   ['Zoology', 'Circulation', 'Easy', 'zoology-ecg-wave.png', 'The wave marked X in this ECG shows:', ['Depolarisation of the atria', 'Depolarisation of the ventricles', 'Repolarisation of the ventricles', 'Closing of the heart valves'], 0, 'X is the P wave. It shows the depolarisation of the atria.']
  ].forEach(([sub, topic, diff, file, text, opts, ans, exp]) => NEET.questions.push({ id: 'Q-' + BASE[sub], sub, topic, diff, text, image: NEET.imgDir + file, img: NEET.imgTag(NEET.imgDir + file), opts, ans, pos: 4, neg: 1, exp, status: 'Active', extra: true }));

  /* Additions, edits and deletions made on the admin pages are kept in this browser */
  const SAMPLE = NEET.questions, store = NEET.collection('questions', SAMPLE, 'id');
  NEET.bank = { save: (id, patch) => { store.save(id, patch); fresh(); }, merge: many => { store.merge(many); fresh(); }, remove: id => { store.remove(id); fresh(); },
    nextId: (sub, more = 0) => 'Q-' + (Math.max(BASE[sub], ...NEET.questions.concat(SAMPLE).filter(q => q.sub === sub).map(q => +q.id.slice(2))) + 1 + more) };
  const fresh = () => { NEET.questions = store.all(); };
  fresh(); document.addEventListener('neet:state', fresh);

  NEET.subLabel = { Physics: 'Physics', Chemistry: 'Chemistry', Botany: 'Biology (Botany)', Zoology: 'Biology (Zoology)' };
  NEET.topics = sub => seen(NEET.questions.filter(q => !sub || q.sub === sub || (sub === 'Biology' && (q.sub === 'Botany' || q.sub === 'Zoology'))).map(q => q.topic).concat(Object.entries(NEET.state.topics || {}).filter(([s]) => !sub || s === sub || (sub === 'Biology' && ['Botany', 'Zoology'].includes(s))).flatMap(([, t]) => t))).sort();

  /* A 180-question paper: 45 active questions per subject. offset gives each examination a different set. */
  NEET.paper = (offset = 0) => ['Physics', 'Chemistry', 'Botany', 'Zoology'].flatMap(s => {
    const pool = SAMPLE.filter(q => q.sub === s && q.status === 'Active' && !q.extra);
    return Array.from({ length: 45 }, (_, i) => pool[(i + offset) % pool.length]);
  });
  /* Question set of one examination: the saved selection, or the sample set */
  NEET.examPaper = code => { const e = NEET.exam(code), ids = e && e.qids; return ids ? ids.map(id => NEET.questions.find(q => q.id === id) || SAMPLE.find(q => q.id === id)).filter(Boolean) : NEET.paper((parseInt(code.slice(-2), 10) - 1) * 4); };
  NEET.usedIn = q => NEET.exams.filter(e => ['Live', 'Stopped', 'Completed', 'Result Published'].includes(e.status) && NEET.examPaper(e.code).some(x => x.id === q.id)).map(e => e.code);
  /* Question Bank of the students. A question that waits in an examination stays hidden until that examination is over. */
  NEET.studentBank = () => { const over = new Set(), wait = new Set(), picked = new Set();
    NEET.exams.forEach(e => { if (!e.q) return; const to = ['Completed', 'Result Published'].includes(e.status) ? over : e.qids ? picked : wait; NEET.examPaper(e.code).forEach(q => to.add(q.id)); });
    return NEET.questions.filter(q => q.status === 'Active' && !picked.has(q.id) && (over.has(q.id) || !wait.has(q.id))).sort((a, b) => (b.at || 0) - (a.at || 0) || !!b.image - !!a.image); };
})();
