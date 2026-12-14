<?php

return [

    /*
    |--------------------------------------------------------------------------
    | String rule names
    |--------------------------------------------------------------------------
    |
    | When true, the package registers rules you can write as strings, like
    | 'id' => 'required|saudi_id'. Turn it off if the names clash with
    | rules of your own; the rule classes keep working either way.
    |
    */

    'register_string_rules' => true,

    /*
    |--------------------------------------------------------------------------
    | Banks by IBAN code
    |--------------------------------------------------------------------------
    |
    | The two digits after the check digits in a Saudi IBAN name the bank.
    | Add or correct entries here if a bank changes; codes 40 and 50 are
    | legacy codes from banks that merged into SNB and SAB.
    |
    */

    'banks' => [
        '05' => ['en' => 'Alinma Bank', 'ar' => 'مصرف الإنماء'],
        '10' => ['en' => 'Saudi National Bank (SNB)', 'ar' => 'البنك الأهلي السعودي'],
        '15' => ['en' => 'Bank Albilad', 'ar' => 'بنك البلاد'],
        '20' => ['en' => 'Riyad Bank', 'ar' => 'بنك الرياض'],
        '30' => ['en' => 'Arab National Bank', 'ar' => 'البنك العربي الوطني'],
        '40' => ['en' => 'Samba (now SNB)', 'ar' => 'سامبا (البنك الأهلي السعودي حالياً)'],
        '45' => ['en' => 'Saudi Awwal Bank (SAB)', 'ar' => 'البنك السعودي الأول'],
        '50' => ['en' => 'Alawwal Bank (now SAB)', 'ar' => 'البنك الأول (البنك السعودي الأول حالياً)'],
        '55' => ['en' => 'Banque Saudi Fransi', 'ar' => 'البنك السعودي الفرنسي'],
        '60' => ['en' => 'Bank AlJazira', 'ar' => 'بنك الجزيرة'],
        '65' => ['en' => 'The Saudi Investment Bank', 'ar' => 'البنك السعودي للاستثمار'],
        '71' => ['en' => 'National Bank of Bahrain', 'ar' => 'بنك البحرين الوطني'],
        '75' => ['en' => 'National Bank of Kuwait', 'ar' => 'بنك الكويت الوطني'],
        '76' => ['en' => 'Bank Muscat', 'ar' => 'بنك مسقط'],
        '80' => ['en' => 'Al Rajhi Bank', 'ar' => 'مصرف الراجحي'],
        '81' => ['en' => 'Deutsche Bank', 'ar' => 'دويتشه بنك'],
        '82' => ['en' => 'National Bank of Pakistan', 'ar' => 'البنك الوطني الباكستاني'],
        '84' => ['en' => 'Ziraat Bank', 'ar' => 'بنك زراعات'],
        '86' => ['en' => 'JPMorgan Chase', 'ar' => 'جي بي مورغان تشيس'],
        '90' => ['en' => 'Gulf International Bank', 'ar' => 'بنك الخليج الدولي'],
        '95' => ['en' => 'Emirates NBD', 'ar' => 'بنك الإمارات دبي الوطني'],
    ],

];
