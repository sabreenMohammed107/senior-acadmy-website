<?php

/*
 * Past trainers, for "إيدين علّمت في سينيور على مر السنين" on the about page.
 * Taken from "Senior Steps Corporate Profile.docx" (section "Senior Steps - Sr. Trainers"):
 * the track each one taught at Senior Steps and, for the five the profile links, their LinkedIn.
 * Photos were cut from the same file; a null image shows initials.
 * Gamal Mohammad is left out: he is the current lead trainer, shown above.
 * Edit content in the admin panel, not here.
 */

$t = fn (string $name, string $track, ?string $photo = null, ?string $linkedin = null) => [
    'name' => $name,
    'track' => $track,
    'image' => $photo ? "assets/photos/past-trainers/{$photo}.jpg" : null,
    'linkedin' => $linkedin,
];

return [
    // Java
    $t('م. سعد جرير', 'Oracle ADF و Java', 'saad-jareer'),
    $t('م. حسام صلاح الدين', 'Java Web', 'hossam-salah-aldin'),
    $t('م. مصطفى الفقي', 'Java Spring', null, 'https://www.linkedin.com/in/mostafa-elfeky-1528ab104/'),
    $t('م. محمد شهبوب', 'Java Web', 'mohamed-shahboub'),
    $t('م. ريمون إبراهيم', 'Java Web', 'remon-ibrahim'),
    $t('م. مجدي حسن', 'Oracle Developer و Java', 'magdy-hassan'),

    // Oracle Fusion Middleware / Python
    $t('م. يحيى ممتاز', 'Oracle Fusion Middleware و Python', 'yahia-momtaz'),

    // Microsoft .NET
    $t('م. أحمد الجندي', 'Full Stack .NET', 'ahmed-elgendy'),
    $t('م. محمد فتحي الشماخ', '.NET و SharePoint', 'mohamed-fathy-el-shmakh'),
    $t('م. مي عمر دسوقي', 'SharePoint', 'mai-omar-desouki', 'https://www.linkedin.com/in/maiomar'),
    $t('م. محمود سيد', 'SharePoint و Dynamics AX', 'mahmoud-sayed'),
    $t('م. علي راجح', '.NET (MCSD)', 'aly-rageh'),
    $t('م. علاء قاسم', '.NET'),
    $t('م. مصطفى أبو العلا', '.NET'),

    // Cisco and system administration
    $t('م. محمد أحمد عبد الجليل', 'Cisco CCNA و CCNP', 'mohamed-abd-el-gelil'),
    $t('م. عزت علي حسين', 'MCSA و CCNA', 'ezat-aly-hussein'),
    $t('م. مؤمن عبد الله', 'Cisco CCNA و CCNP Security', 'momen-abdallah'),
    $t('م. محمد عادل شبل', 'Networking و Security'),
    $t('م. نعمة محمود', 'Cisco CCNA و CCNP', 'nemah-mahmoud', 'https://www.linkedin.com/in/engineern3mhmahmoud/'),
    $t('م. مصطفى حسن', 'MCSA و VMware'),
    $t('م. مصطفى محمود فريد', 'Network Security', 'mustafa-fared'),

    // Oracle
    $t('م. محمد عبد المنعم', 'Oracle DBA', 'mohamed-abd-el-monem'),
    $t('م. محمد أحمد منير', 'Oracle DBA', 'mohamed-moner'),
    $t('م. محمد عمرو', 'Oracle APEX و Forms'),

    // Cyber security
    $t('م. مصطفى عبد المجيد', 'Cyber Security و SOC', 'mostafa-abd-el-majeed'),
    $t('م. محمد فاضل', 'Offensive Security و Python', 'mohamed-fadel'),
    $t('م. هشام محمود', 'Hacking و Security', 'hesham-mahmoud'),
    $t('م. أحمد هشام', 'Offensive Security', 'ahmad-hesham'),
    $t('م. محمد هيكل', 'Hacking'),

    // Mobile
    $t('م. إسلام يوسف', 'Java و Android', 'eslam-youssuf'),
    $t('م. وليد الشافعي', 'Android', 'walid-el-shafai', 'https://www.linkedin.com/in/walid-el-shafai-6235a745'),
    $t('م. إسلام عبد العال الحسيني', 'Android', 'eslam-el-hoseiny'),
    $t('م. محمد يحيى', 'Android', 'mohamed-yahia'),
    $t('م. محمد نبيل', 'Android', 'mohamed-nabil'),
    $t('م. أمير محمد', 'Android و Flutter', 'amir-mohamed'),
    $t('م. هاني عبد الله', 'Java و Android', 'hany-abdallah'),
    $t('م. عبد الله منصور', 'Android', 'abdullah-mansour'),
    $t('م. محمد جمعة', 'Android', 'mohamed-gomaa'),
    $t('م. هاجر عبد الغفار', 'Android', 'hagar-abdelghafar'),
    $t('م. باسم علام', 'Flutter', 'basem-allam'),

    // Data
    $t('م. عمر سعد', 'Data Analysis', 'omar-saad', 'https://www.linkedin.com/in/omar-saad24/'),

    // Open source, PHP and Python
    $t('م. حسام حسن', 'Open Source (PHP و Django)', 'hossam-hassan'),
    $t('م. محمود أحمد', 'Python و Django'),
    $t('م. مصطفى الجزار', 'PHP', 'mostafa-el-gazzar'),
    $t('م. فتحي طارق', 'PHP و Laravel', 'fathi-tarek'),
    $t('م. محمود السعيد', 'PHP Back End', 'mahmoud-el-said'),

    // Web and front end
    $t('م. دعاء صبحي', 'Web Development', 'doaa-sobhy'),
    $t('م. أيمن طاهر', 'UI و Front End', 'ayman-taher'),
    $t('م. علي الدجوي', 'UI و Front End', 'aly-el-degwy'),
    $t('م. محمد جمال', 'UI و Front End', 'mohamed-gamal'),
    $t('م. مي عبد العزيز', 'UI و Front End'),
    $t('م. محمد الصاوي', 'Front End', 'mohamed-el-sawy'),
    $t('م. أحمد سيد', 'Web Development', 'ahmed-sayed'),
    $t('م. محمد لطفي', 'UI و Front End', 'mohamed-lotfy'),

    // Full stack
    $t('م. حمادة محمود', 'Full Stack', 'hamada-mahmoud'),
    $t('م. عبد الله عبد الفتاح', 'Full Stack (.NET و PHP)', 'abdallah-abd-el-fattah'),
];
