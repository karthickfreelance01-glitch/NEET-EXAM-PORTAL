/* Sample data used to populate the static UI.
   In Laravel these come from controllers / Eloquent models. */
window.NEET = window.NEET || {};

NEET.org = {
  name: 'Macnus NEET Academy',
  short: 'Macnus NEET',
  tagline: 'Model Examination',
  phone: '+91 98765 43210',
  email: 'exams@macnusneet.in',
  address: '2nd Floor, Gandhi Road, Erode, Tamil Nadu 638001'
};

NEET.students = [
  {reg:'NMX26-00142', name:'Aarav Krishnan', email:'aarav.k@gmail.com', mobile:'98431 22014', gender:'Male', cat:'OBC-NCL', state:'Tamil Nadu', city:'Erode', batch:'B01', pay:'Paid', status:'Active', date:'08 Dec 2026'},
  {reg:'NMX26-00141', name:'Diya Ramesh', email:'diya.r@gmail.com', mobile:'90031 55621', gender:'Female', cat:'General', state:'Tamil Nadu', city:'Coimbatore', batch:'B01', pay:'Paid', status:'Active', date:'08 Dec 2026'},
  {reg:'NMX26-00140', name:'Mohammed Irfan', email:'irfan.m@yahoo.com', mobile:'97890 11234', gender:'Male', cat:'OBC-NCL', state:'Kerala', city:'Palakkad', batch:'B02', pay:'Pending', status:'Inactive', date:'07 Dec 2026'},
  {reg:'NMX26-00139', name:'Sneha Venkatesh', email:'sneha.v@gmail.com', mobile:'99942 87651', gender:'Female', cat:'SC', state:'Tamil Nadu', city:'Salem', batch:'B02', pay:'Paid', status:'Active', date:'07 Dec 2026'},
  {reg:'NMX26-00138', name:'Karthik Subramani', email:'karthik.s@gmail.com', mobile:'94430 66120', gender:'Male', cat:'General', state:'Karnataka', city:'Bengaluru', batch:'B01', pay:'Paid', status:'Active', date:'06 Dec 2026'},
  {reg:'NMX26-00137', name:'Ananya Iyer', email:'ananya.i@outlook.com', mobile:'98400 33218', gender:'Female', cat:'EWS', state:'Tamil Nadu', city:'Chennai', batch:'B03', pay:'Failed', status:'Inactive', date:'06 Dec 2026'},
  {reg:'NMX26-00136', name:'Rahul Prakash', email:'rahul.p@gmail.com', mobile:'90872 44190', gender:'Male', cat:'ST', state:'Tamil Nadu', city:'Nilgiris', batch:'B03', pay:'Paid', status:'Active', date:'05 Dec 2026'},
  {reg:'NMX26-00135', name:'Fathima Nasreen', email:'fathima.n@gmail.com', mobile:'95666 78123', gender:'Female', cat:'OBC-NCL', state:'Tamil Nadu', city:'Tiruppur', batch:'B02', pay:'Paid', status:'Active', date:'05 Dec 2026'},
  {reg:'NMX26-00134', name:'Vikram Selvam', email:'vikram.s@gmail.com', mobile:'93611 20987', gender:'Male', cat:'General', state:'Tamil Nadu', city:'Madurai', batch:'B01', pay:'Refunded', status:'Inactive', date:'04 Dec 2026'},
  {reg:'NMX26-00133', name:'Meera Nair', email:'meera.nair@gmail.com', mobile:'98950 11876', gender:'Female', cat:'General', state:'Kerala', city:'Kochi', batch:'B03', pay:'Paid', status:'Active', date:'04 Dec 2026'},
  {reg:'NMX26-00132', name:'Harish Kumar', email:'harish.k@gmail.com', mobile:'90039 88721', gender:'Male', cat:'SC', state:'Tamil Nadu', city:'Trichy', batch:'B02', pay:'Paid', status:'Active', date:'03 Dec 2026'},
  {reg:'NMX26-00131', name:'Priya Dharshini', email:'priya.d@gmail.com', mobile:'97504 33109', gender:'Female', cat:'OBC-NCL', state:'Tamil Nadu', city:'Namakkal', batch:'B01', pay:'Pending', status:'Inactive', date:'03 Dec 2026'}
];

NEET.payments = [
  {txn:'pay_PQx81LmA2bC9', order:'order_PQx7Za91', inv:'INV-2026-0142', reg:'NMX26-00142', name:'Aarav Krishnan', amt:1499, method:'UPI', status:'Captured', date:'08 Dec 2026, 10:42 AM'},
  {txn:'pay_PQw55KqZ8rT1', order:'order_PQw4Hd22', inv:'INV-2026-0141', reg:'NMX26-00141', name:'Diya Ramesh', amt:1499, method:'Card', status:'Captured', date:'08 Dec 2026, 09:15 AM'},
  {txn:'—', order:'order_PQv3Lk10', inv:'—', reg:'NMX26-00140', name:'Mohammed Irfan', amt:1499, method:'—', status:'Created', date:'07 Dec 2026, 07:51 PM'},
  {txn:'pay_PQu12NbX4yH6', order:'order_PQu0Mm71', inv:'INV-2026-0139', reg:'NMX26-00139', name:'Sneha Venkatesh', amt:999, method:'UPI', status:'Captured', date:'07 Dec 2026, 04:20 PM'},
  {txn:'pay_PQt98JhC7wE3', order:'order_PQt8Rr45', inv:'INV-2026-0138', reg:'NMX26-00138', name:'Karthik Subramani', amt:2499, method:'Netbanking', status:'Captured', date:'06 Dec 2026, 06:05 PM'},
  {txn:'pay_PQs44GfV1uK8', order:'order_PQs3Tt09', inv:'—', reg:'NMX26-00137', name:'Ananya Iyer', amt:1499, method:'Card', status:'Failed', date:'06 Dec 2026, 11:30 AM'},
  {txn:'pay_PQr21DsB6pL2', order:'order_PQr1Qq63', inv:'INV-2026-0136', reg:'NMX26-00136', name:'Rahul Prakash', amt:999, method:'UPI', status:'Captured', date:'05 Dec 2026, 02:12 PM'},
  {txn:'pay_PQq07AzN3mJ5', order:'order_PQq0Ww88', inv:'INV-2026-0135', reg:'NMX26-00135', name:'Fathima Nasreen', amt:1499, method:'UPI', status:'Captured', date:'05 Dec 2026, 10:01 AM'},
  {txn:'pay_PQp66XcM9nG4', order:'order_PQp5Ee14', inv:'INV-2026-0134', reg:'NMX26-00134', name:'Vikram Selvam', amt:1499, method:'Card', status:'Refunded', date:'04 Dec 2026, 05:44 PM'},
  {txn:'pay_PQo33VbL2kF7', order:'order_PQo2Yy52', inv:'INV-2026-0133', reg:'NMX26-00133', name:'Meera Nair', amt:2499, method:'UPI', status:'Captured', date:'04 Dec 2026, 09:28 AM'}
];

NEET.questions = [
  {id:'Q-1048', sub:'Physics', topic:'Laws of Motion', diff:'Medium', text:'A block of mass 2 kg rests on a rough inclined plane of inclination 30°. If the coefficient of static friction is 0.7, the frictional force acting on the block is:', opts:['9.8 N','11.9 N','17.0 N','4.9 N'], ans:0, pos:4, neg:1, status:'Active'},
  {id:'Q-1047', sub:'Physics', topic:'Current Electricity', diff:'Easy', text:'The SI unit of electrical resistivity is:', opts:['Ohm','Ohm-metre','Ohm per metre','Siemens'], ans:1, pos:4, neg:1, status:'Active'},
  {id:'Q-1046', sub:'Physics', topic:'Optics', diff:'Hard', text:'A convex lens of focal length 20 cm is placed in contact with a concave lens of focal length 30 cm. The focal length of the combination is:', opts:['12 cm','50 cm','60 cm','−60 cm'], ans:2, pos:4, neg:1, status:'Active'},
  {id:'Q-2031', sub:'Chemistry', topic:'Chemical Bonding', diff:'Medium', text:'Which of the following molecules has a non-zero dipole moment?', opts:['CO₂','BF₃','NH₃','CCl₄'], ans:2, pos:4, neg:1, status:'Active'},
  {id:'Q-2030', sub:'Chemistry', topic:'Organic Chemistry', diff:'Medium', text:'The IUPAC name of CH₃–CH(OH)–CH₂–CH₃ is:', opts:['Butan-1-ol','Butan-2-ol','2-Methylpropan-1-ol','Propan-2-ol'], ans:1, pos:4, neg:1, status:'Active'},
  {id:'Q-2029', sub:'Chemistry', topic:'Thermodynamics', diff:'Hard', text:'For a spontaneous process at constant temperature and pressure, the change in Gibbs free energy (ΔG) is:', opts:['Positive','Zero','Negative','Infinite'], ans:2, pos:4, neg:1, status:'Draft'},
  {id:'Q-3112', sub:'Botany', topic:'Plant Physiology', diff:'Easy', text:'The site of light reaction in photosynthesis is:', opts:['Stroma','Thylakoid membrane','Mitochondrial matrix','Cytoplasm'], ans:1, pos:4, neg:1, status:'Active'},
  {id:'Q-3111', sub:'Botany', topic:'Cell Biology', diff:'Medium', text:'Which of the following organelles is known as the "suicidal bag" of the cell?', opts:['Ribosome','Golgi body','Lysosome','Peroxisome'], ans:2, pos:4, neg:1, status:'Active'},
  {id:'Q-3110', sub:'Botany', topic:'Genetics', diff:'Hard', text:'In a dihybrid cross between two heterozygous pea plants, the phenotypic ratio of the F₂ generation is:', opts:['3 : 1','1 : 2 : 1','9 : 3 : 3 : 1','1 : 1 : 1 : 1'], ans:2, pos:4, neg:1, status:'Active'},
  {id:'Q-4207', sub:'Zoology', topic:'Human Physiology', diff:'Medium', text:'The pacemaker of the human heart is the:', opts:['AV node','SA node','Bundle of His','Purkinje fibres'], ans:1, pos:4, neg:1, status:'Active'},
  {id:'Q-4206', sub:'Zoology', topic:'Human Reproduction', diff:'Easy', text:'Fertilisation in humans normally takes place in the:', opts:['Uterus','Cervix','Ampullary region of fallopian tube','Ovary'], ans:2, pos:4, neg:1, status:'Active'},
  {id:'Q-4205', sub:'Zoology', topic:'Animal Kingdom', diff:'Medium', text:'Which of the following animals shows radial symmetry?', opts:['Earthworm','Starfish (adult)','Cockroach','Frog'], ans:1, pos:4, neg:1, status:'Inactive'}
];

NEET.batches = [
  {code:'B01', name:'Batch 01', exam:'NEET Model Examination 01', students:186, questions:180, dur:'3h 20m', marks:720, start:'14 Dec 2026', end:'14 Dec 2026', status:'Scheduled'},
  {code:'B02', name:'Batch 02', exam:'NEET Model Examination 02', students:142, questions:180, dur:'3h 20m', marks:720, start:'10 Dec 2026', end:'10 Dec 2026', status:'Live'},
  {code:'B03', name:'Batch 03', exam:'NEET Model Examination 03', students:121, questions:180, dur:'3h 20m', marks:720, start:'28 Nov 2026', end:'28 Nov 2026', status:'Completed'},
  {code:'B04', name:'Batch 04', exam:'NEET Grand Test — Full Syllabus', students:0, questions:0, dur:'3h 20m', marks:720, start:'04 Jan 2027', end:'04 Jan 2027', status:'Draft'}
];

NEET.exams = [
  {code:'NMX-01', title:'NEET Model Examination 01', batch:'B01', date:'14 Dec 2026', time:'02:00 PM – 05:20 PM', q:180, marks:720, status:'Scheduled'},
  {code:'NMX-02', title:'NEET Model Examination 02', batch:'B02', date:'10 Dec 2026', time:'02:00 PM – 05:20 PM', q:180, marks:720, status:'Live'},
  {code:'NMX-03', title:'NEET Model Examination 03', batch:'B03', date:'28 Nov 2026', time:'02:00 PM – 05:20 PM', q:180, marks:720, status:'Result Published'},
  {code:'NMX-04', title:'NEET Grand Test — Full Syllabus', batch:'B04', date:'04 Jan 2027', time:'10:00 AM – 01:20 PM', q:180, marks:720, status:'Draft'}
];

NEET.results = [
  {rank:1, reg:'NMX26-00133', name:'Meera Nair', cat:'General', phy:148, chem:156, bio:330, total:634, attempted:178, correct:163, wrong:15},
  {rank:2, reg:'NMX26-00136', name:'Rahul Prakash', cat:'ST', phy:132, chem:149, bio:322, total:603, attempted:176, correct:157, wrong:19},
  {rank:3, reg:'NMX26-00142', name:'Aarav Krishnan', cat:'OBC-NCL', phy:121, chem:140, bio:318, total:579, attempted:176, correct:151, wrong:25},
  {rank:4, reg:'NMX26-00135', name:'Fathima Nasreen', cat:'OBC-NCL', phy:118, chem:131, bio:305, total:554, attempted:171, correct:145, wrong:26},
  {rank:5, reg:'NMX26-00139', name:'Sneha Venkatesh', cat:'SC', phy:97, chem:128, bio:296, total:521, attempted:169, correct:138, wrong:31},
  {rank:6, reg:'NMX26-00138', name:'Karthik Subramani', cat:'General', phy:104, chem:112, bio:281, total:497, attempted:166, correct:132, wrong:34},
  {rank:7, reg:'NMX26-00132', name:'Harish Kumar', cat:'SC', phy:85, chem:101, bio:268, total:454, attempted:161, correct:121, wrong:40},
  {rank:8, reg:'NMX26-00141', name:'Diya Ramesh', cat:'General', phy:72, chem:96, bio:252, total:420, attempted:158, correct:114, wrong:44}
];
