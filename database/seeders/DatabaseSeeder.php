<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Users ───────────────────────────────────────────────────────────
        DB::table('users')->insert([
            [
                'name'                => 'Admin User',
                'email'               => 'admin@pest.com',
                'password'            => Hash::make('admin123'),
                'role'                => 'admin',
                'language_preference' => 'en',
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
            [
                'name'                => 'Farmer User',
                'email'               => 'farmer@pest.com',
                'password'            => Hash::make('farmer123'),
                'role'                => 'farmer',
                'language_preference' => 'pa',
                'created_at'          => now(),
                'updated_at'          => now(),
            ],
        ]);

        // ─── Crops ───────────────────────────────────────────────────────────
        DB::table('crops')->insert([
            [
                'name_en'        => 'Rice',
                'name_hi'        => 'चावल',
                'name_pa'        => 'ਚੌਲ',
                'description_en' => 'Rice is a staple food crop grown across Asia. It thrives in waterlogged paddy fields and is susceptible to several serious insect pests.',
                'description_hi' => 'चावल एशिया में उगाई जाने वाली एक प्रमुख खाद्य फसल है। यह जलयुक्त धान के खेतों में पनपती है और कई गंभीर कीटों के प्रति संवेदनशील है।',
                'description_pa' => 'ਚੌਲ ਏਸ਼ੀਆ ਵਿੱਚ ਉਗਾਈ ਜਾਣ ਵਾਲੀ ਇੱਕ ਮੁੱਖ ਖੁਰਾਕੀ ਫਸਲ ਹੈ। ਇਹ ਭਿੱਜੇ ਖੇਤਾਂ ਵਿੱਚ ਉੱਗਦੀ ਹੈ ਅਤੇ ਕਈ ਗੰਭੀਰ ਕੀੜਿਆਂ ਲਈ ਸੰਵੇਦਨਸ਼ੀਲ ਹੈ।',
                'image'          => null,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name_en'        => 'Wheat',
                'name_hi'        => 'गेहूं',
                'name_pa'        => 'ਕਣਕ',
                'description_en' => 'Wheat is a major winter cereal crop grown extensively in northern India and Punjab. It is the primary source of flour for bread making.',
                'description_hi' => 'गेहूं उत्तरी भारत और पंजाब में व्यापक रूप से उगाई जाने वाली एक प्रमुख शीतकालीन अनाज फसल है।',
                'description_pa' => 'ਕਣਕ ਉੱਤਰੀ ਭਾਰਤ ਅਤੇ ਪੰਜਾਬ ਵਿੱਚ ਵਿਆਪਕ ਤੌਰ \'ਤੇ ਉਗਾਈ ਜਾਣ ਵਾਲੀ ਇੱਕ ਪ੍ਰਮੁੱਖ ਸਰਦੀਆਂ ਦੀ ਅਨਾਜ ਫਸਲ ਹੈ।',
                'image'          => null,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name_en'        => 'Maize',
                'name_hi'        => 'मक्का',
                'name_pa'        => 'ਮੱਕੀ',
                'description_en' => 'Maize (corn) is a versatile crop used for food, feed and industrial purposes. It is one of the most widely grown grain crops in the world.',
                'description_hi' => 'मक्का एक बहुउद्देशीय फसल है जिसका उपयोग भोजन, पशु चारा और औद्योगिक प्रयोजनों के लिए किया जाता है।',
                'description_pa' => 'ਮੱਕੀ ਇੱਕ ਬਹੁਮੁਖੀ ਫਸਲ ਹੈ ਜੋ ਭੋਜਨ, ਚਾਰੇ ਅਤੇ ਉਦਯੋਗਿਕ ਉਦੇਸ਼ਾਂ ਲਈ ਵਰਤੀ ਜਾਂਦੀ ਹੈ।',
                'image'          => null,
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);

        // ─── Pests ───────────────────────────────────────────────────────────
        // Rice ID=1, Wheat ID=2, Maize ID=3
        DB::table('pests')->insert([
            // Pest 1: Brown Planthopper (Rice)
            [
                'crop_id'        => 1,
                'name_en'        => 'Brown Planthopper',
                'name_hi'        => 'भूरा फुदका',
                'name_pa'        => 'ਭੂਰਾ ਪਲਾਂਟਹੌਪਰ',
                'scientific_name'=> 'Nilaparvata lugens',
                'description_en' => 'The brown planthopper is the most destructive insect pest of rice worldwide. It sucks phloem sap from the base of rice tillers causing hopperburn.',
                'description_hi' => 'भूरा फुदका दुनिया भर में चावल का सबसे विनाशकारी कीट है। यह चावल के तिलर के आधार से फ्लोएम रस चूसता है।',
                'description_pa' => 'ਭੂਰਾ ਪਲਾਂਟਹੌਪਰ ਦੁਨੀਆ ਭਰ ਵਿੱਚ ਚੌਲਾਂ ਦਾ ਸਭ ਤੋਂ ਨੁਕਸਾਨਦੇਹ ਕੀੜਾ ਹੈ।',
                'symptoms_en'    => 'Yellowing and wilting of plants (hopperburn), circular patches of dead plants in the field, presence of insects at the base of plants.',
                'symptoms_hi'    => 'पौधों का पीला पड़ना और मुरझाना (हॉपरबर्न), खेत में मृत पौधों के गोलाकार धब्बे, पौधों के आधार पर कीटों की उपस्थिति।',
                'symptoms_pa'    => 'ਪੌਦਿਆਂ ਦਾ ਪੀਲਾ ਪੈਣਾ ਅਤੇ ਮੁਰਝਾਉਣਾ, ਖੇਤ ਵਿੱਚ ਮਰੇ ਪੌਦਿਆਂ ਦੇ ਗੋਲਾਕਾਰ ਧੱਬੇ।',
                'image'          => null,
                'severity'       => 'high',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            // Pest 2: Stem Borer (Rice)
            [
                'crop_id'        => 1,
                'name_en'        => 'Stem Borer',
                'name_hi'        => 'तना छेदक',
                'name_pa'        => 'ਤਣੇ ਦਾ ਕੀੜਾ',
                'scientific_name'=> 'Scirpophaga incertulas',
                'description_en' => 'The stem borer is a major pest of rice that bores into the stem, causing deadheart at the vegetative stage and whitehead at the reproductive stage.',
                'description_hi' => 'तना छेदक चावल का एक प्रमुख कीट है जो तने में छेद करता है, जिससे वानस्पतिक अवस्था में डेडहार्ट और प्रजनन अवस्था में व्हाइटहेड होता है।',
                'description_pa' => 'ਤਣੇ ਦਾ ਕੀੜਾ ਚੌਲਾਂ ਦਾ ਇੱਕ ਪ੍ਰਮੁੱਖ ਕੀੜਾ ਹੈ ਜੋ ਤਣੇ ਵਿੱਚ ਛੇਕ ਕਰਦਾ ਹੈ।',
                'symptoms_en'    => 'Deadheart: the central shoot dies and turns brown. Whitehead: the panicle is empty and turns white. Entry holes visible on stems.',
                'symptoms_hi'    => 'डेडहार्ट: केंद्रीय शूट मर जाता है और भूरा हो जाता है। व्हाइटहेड: बाली खाली होती है और सफेद हो जाती है।',
                'symptoms_pa'    => 'ਡੈੱਡਹਾਰਟ: ਕੇਂਦਰੀ ਕਮਤ ਮਰ ਜਾਂਦੀ ਹੈ ਅਤੇ ਭੂਰੀ ਹੋ ਜਾਂਦੀ ਹੈ। ਵ੍ਹਾਈਟਹੈੱਡ: ਬਾਲੀ ਖਾਲੀ ਹੁੰਦੀ ਹੈ ਅਤੇ ਚਿੱਟੀ ਹੋ ਜਾਂਦੀ ਹੈ।',
                'image'          => null,
                'severity'       => 'high',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            // Pest 3: Aphid (Wheat)
            [
                'crop_id'        => 2,
                'name_en'        => 'Aphid',
                'name_hi'        => 'माहू',
                'name_pa'        => 'ਮਾਹੂ',
                'scientific_name'=> 'Rhopalosiphum padi',
                'description_en' => 'Aphids are small soft-bodied insects that feed on wheat by sucking plant sap. They can also transmit viral diseases to wheat crops.',
                'description_hi' => 'माहू छोटे नरम शरीर वाले कीट हैं जो पौधे का रस चूसकर गेहूं पर भोजन करते हैं। वे गेहूं की फसल में वायरल रोग भी फैला सकते हैं।',
                'description_pa' => 'ਮਾਹੂ ਛੋਟੇ ਨਰਮ ਸਰੀਰ ਵਾਲੇ ਕੀੜੇ ਹਨ ਜੋ ਕਣਕ ਤੋਂ ਰਸ ਚੂਸਦੇ ਹਨ।',
                'symptoms_en'    => 'Curling and yellowing of leaves, sticky honeydew secretion, black sooty mold on leaves, stunted plant growth.',
                'symptoms_hi'    => 'पत्तियों का मुड़ना और पीला पड़ना, चिपचिपे हनीड्यू का स्राव, पत्तियों पर काली कालिख का फफूंद।',
                'symptoms_pa'    => 'ਪੱਤਿਆਂ ਦਾ ਮੁੜਨਾ ਅਤੇ ਪੀਲਾ ਪੈਣਾ, ਚਿਪਚਿਪਾ ਹਨੀਡਿਊ ਦਾ ਨਿਕਾਸ।',
                'image'          => null,
                'severity'       => 'medium',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            // Pest 4: Fall Armyworm (Maize)
            [
                'crop_id'        => 3,
                'name_en'        => 'Fall Armyworm',
                'name_hi'        => 'फॉल आर्मीवर्म',
                'name_pa'        => 'ਫਾਲ ਆਰਮੀਵਰਮ',
                'scientific_name'=> 'Spodoptera frugiperda',
                'scientific_name'=> 'Spodoptera frugiperda',
                'description_en' => 'Fall armyworm is an invasive pest that attacks maize plants, feeding on leaves and growing points. It can cause yield losses of 20-73%.',
                'description_hi' => 'फॉल आर्मीवर्म एक आक्रामक कीट है जो मक्का के पौधों पर हमला करता है, पत्तियों और बढ़ती बिंदुओं को खाता है।',
                'description_pa' => 'ਫਾਲ ਆਰਮੀਵਰਮ ਇੱਕ ਹਮਲਾਵਰ ਕੀੜਾ ਹੈ ਜੋ ਮੱਕੀ ਦੇ ਪੌਦਿਆਂ \'ਤੇ ਹਮਲਾ ਕਰਦਾ ਹੈ।',
                'symptoms_en'    => 'Window pane feeding damage on young leaves, presence of frass (excrement) in the whorl, ragged leaf feeding damage, entry holes into the stem.',
                'symptoms_hi'    => 'युवा पत्तियों पर खिड़की के शीशे जैसा खाने का नुकसान, व्होर्ल में मल की उपस्थिति, तने में प्रवेश छेद।',
                'symptoms_pa'    => 'ਨੌਜਵਾਨ ਪੱਤਿਆਂ \'ਤੇ ਖਿੜਕੀ ਵਰਗਾ ਨੁਕਸਾਨ, ਤਣੇ ਵਿੱਚ ਛੇਕ।',
                'image'          => null,
                'severity'       => 'high',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            // Pest 5: Termite (Wheat)
            [
                'crop_id'        => 2,
                'name_en'        => 'Termite',
                'name_hi'        => 'दीमक',
                'name_pa'        => 'ਦੀਮਕ',
                'scientific_name'=> 'Odontotermes obesus',
                'description_en' => 'Termites attack wheat roots and stems, causing wilting and drying of plants especially during dry spells. Damage is more severe in light soils.',
                'description_hi' => 'दीमक गेहूं की जड़ों और तनों पर हमला करती है, जिससे विशेष रूप से शुष्क काल के दौरान पौधे मुरझा जाते हैं और सूख जाते हैं।',
                'description_pa' => 'ਦੀਮਕ ਕਣਕ ਦੀਆਂ ਜੜ੍ਹਾਂ ਅਤੇ ਤਣਿਆਂ \'ਤੇ ਹਮਲਾ ਕਰਦੀ ਹੈ।',
                'symptoms_en'    => 'Wilting and drying of plants, hollow stems, tunnels in roots, plants pull out easily from soil, more damage in patches.',
                'symptoms_hi'    => 'पौधों का मुरझाना और सूखना, खोखले तने, जड़ों में सुरंगें, पौधे आसानी से मिट्टी से निकल जाते हैं।',
                'symptoms_pa'    => 'ਪੌਦਿਆਂ ਦਾ ਮੁਰਝਾਉਣਾ ਅਤੇ ਸੁੱਕਣਾ, ਖੋਖਲੇ ਤਣੇ, ਜੜ੍ਹਾਂ ਵਿੱਚ ਸੁਰੰਗਾਂ।',
                'image'          => null,
                'severity'       => 'medium',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);

        // ─── Management ──────────────────────────────────────────────────────
        DB::table('management')->insert([
            // Brown Planthopper (pest_id=1) - Chemical
            [
                'pest_id'           => 1,
                'method_type'       => 'chemical',
                'recommendation_en' => 'Apply Imidacloprid 200 SL @ 0.3 ml/L water or Thiamethoxam 25 WG @ 0.2 g/L water as a foliar spray at the base of plants.',
                'recommendation_hi' => 'पौधों के आधार पर पर्णीय छिड़काव के रूप में 0.3 मिलीलीटर/लीटर पानी में इमिडाक्लोप्रिड 200 एसएल या 0.2 ग्राम/लीटर पानी में थायामेथोक्साम 25 डब्ल्यूजी लगाएं।',
                'recommendation_pa' => 'ਪੌਦਿਆਂ ਦੇ ਅਧਾਰ \'ਤੇ ਇਮੀਡਾਕਲੋਪ੍ਰਿਡ 200 ਐਸਐਲ @ 0.3 ਮਿਲੀਲੀਟਰ/ਲੀਟਰ ਪਾਣੀ ਦਾ ਛਿੜਕਾਅ ਕਰੋ।',
                'dosage'            => 'Imidacloprid 200 SL: 0.3 ml/L | Thiamethoxam 25 WG: 0.2 g/L',
                'precautions_en'    => 'Avoid spraying during flowering. Use protective clothing and masks. Do not spray in windy conditions.',
                'precautions_hi'    => 'फूल आने के दौरान छिड़काव से बचें। सुरक्षात्मक कपड़े और मास्क पहनें।',
                'precautions_pa'    => 'ਫੁੱਲ ਆਉਣ ਦੌਰਾਨ ਛਿੜਕਾਅ ਤੋਂ ਬਚੋ। ਸੁਰੱਖਿਆਤਮਕ ਕੱਪੜੇ ਅਤੇ ਮਾਸਕ ਪਹਿਨੋ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            // Brown Planthopper - Biological
            [
                'pest_id'           => 1,
                'method_type'       => 'biological',
                'recommendation_en' => 'Conserve natural enemies like spiders, mirid bugs, and parasitoids. Release Cyrtorhinus lividipennis (a natural predator) in the field. Avoid broad-spectrum insecticides that kill natural enemies.',
                'recommendation_hi' => 'मकड़ियों, मिरिड बग्स और परजीवियों जैसे प्राकृतिक शत्रुओं को संरक्षित करें। खेत में Cyrtorhinus lividipennis (एक प्राकृतिक परभक्षी) छोड़ें।',
                'recommendation_pa' => 'ਮੱਕੜੀਆਂ, ਮਿਰਿਡ ਬੱਗਾਂ ਵਰਗੇ ਕੁਦਰਤੀ ਦੁਸ਼ਮਣਾਂ ਦੀ ਸੰਭਾਲ ਕਰੋ।',
                'dosage'            => null,
                'precautions_en'    => 'Avoid excessive use of nitrogen fertilizers as it promotes pest multiplication.',
                'precautions_hi'    => 'नाइट्रोजन उर्वरकों के अत्यधिक उपयोग से बचें क्योंकि यह कीट प्रजनन को बढ़ावा देता है।',
                'precautions_pa'    => 'ਨਾਈਟ੍ਰੋਜਨ ਖਾਦਾਂ ਦੀ ਵੱਧ ਵਰਤੋਂ ਤੋਂ ਬਚੋ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            // Stem Borer (pest_id=2) - Chemical
            [
                'pest_id'           => 2,
                'method_type'       => 'chemical',
                'recommendation_en' => 'Apply Carbofuran 3G granules @ 25 kg/ha at 15 days after transplanting. Alternatively use Chlorpyrifos 20 EC @ 2.5 ml/L as foliar spray.',
                'recommendation_hi' => 'रोपाई के 15 दिन बाद 25 किग्रा/हेक्टेयर कार्बोफुरान 3जी दाने लगाएं। वैकल्पिक रूप से क्लोरपाइरीफोस 20 ईसी @ 2.5 मिली/लीटर का पर्णीय छिड़काव करें।',
                'recommendation_pa' => 'ਰੋਪਾਈ ਤੋਂ 15 ਦਿਨ ਬਾਅਦ ਕਾਰਬੋਫੁਰਾਨ 3 ਜੀ ਦਾਣੇ @ 25 ਕਿਲੋ/ਹੈਕਟੇਅਰ ਲਗਾਓ।',
                'dosage'            => 'Carbofuran 3G: 25 kg/ha | Chlorpyrifos 20 EC: 2.5 ml/L water',
                'precautions_en'    => 'Handle carbofuran with extreme caution as it is highly toxic. Wear gloves and keep away from water bodies.',
                'precautions_hi'    => 'कार्बोफुरान को अत्यंत सावधानी के साथ संभालें क्योंकि यह अत्यधिक जहरीला है।',
                'precautions_pa'    => 'ਕਾਰਬੋਫੁਰਾਨ ਨੂੰ ਬਹੁਤ ਸਾਵਧਾਨੀ ਨਾਲ ਸੰਭਾਲੋ ਕਿਉਂਕਿ ਇਹ ਬਹੁਤ ਜ਼ਹਿਰੀਲਾ ਹੈ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            // Stem Borer - Biological
            [
                'pest_id'           => 2,
                'method_type'       => 'biological',
                'recommendation_en' => 'Release Trichogramma japonicum @ 1 lakh/ha at weekly intervals from 30 days after transplanting. Use light traps to monitor adult moth populations.',
                'recommendation_hi' => 'रोपाई के 30 दिन बाद से साप्ताहिक अंतराल पर ट्राइकोग्रामा जापोनिकम @ 1 लाख/हेक्टेयर छोड़ें।',
                'recommendation_pa' => 'ਰੋਪਾਈ ਦੇ 30 ਦਿਨ ਬਾਅਦ ਤੋਂ ਟ੍ਰਾਈਕੋਗ੍ਰਾਮਾ ਜਾਪੋਨਿਕਮ @ 1 ਲੱਖ/ਹੈਕਟੇਅਰ ਛੱਡੋ।',
                'dosage'            => 'Trichogramma japonicum: 1 lakh/ha per week',
                'precautions_en'    => 'Do not apply chemical insecticides when releasing Trichogramma as they will kill the beneficial insects.',
                'precautions_hi'    => 'ट्राइकोग्रामा छोड़ते समय रासायनिक कीटनाशकों का उपयोग न करें।',
                'precautions_pa'    => 'ਟ੍ਰਾਈਕੋਗ੍ਰਾਮਾ ਛੱਡਣ ਵੇਲੇ ਰਸਾਇਣਕ ਕੀਟਨਾਸ਼ਕਾਂ ਦੀ ਵਰਤੋਂ ਨਾ ਕਰੋ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            // Aphid (pest_id=3) - Chemical
            [
                'pest_id'           => 3,
                'method_type'       => 'chemical',
                'recommendation_en' => 'Spray Dimethoate 30 EC @ 1.5 ml/L or Chlorpyrifos 20 EC @ 2 ml/L water when aphid population exceeds 50 per ear head.',
                'recommendation_hi' => 'जब माहू की आबादी प्रति बाली 50 से अधिक हो जाए तो डाइमेथोएट 30 ईसी @ 1.5 मिली/लीटर या क्लोरपाइरीफोस 20 ईसी @ 2 मिली/लीटर का छिड़काव करें।',
                'recommendation_pa' => 'ਜਦੋਂ ਮਾਹੂ ਦੀ ਆਬਾਦੀ ਪ੍ਰਤੀ ਸਿੱਟਾ 50 ਤੋਂ ਵੱਧ ਜਾਵੇ ਤਾਂ ਡਾਇਮੇਥੋਏਟ @ 1.5 ਮਿਲੀਲੀਟਰ/ਲੀਟਰ ਦਾ ਛਿੜਕਾਅ ਕਰੋ।',
                'dosage'            => 'Dimethoate 30 EC: 1.5 ml/L | Chlorpyrifos 20 EC: 2 ml/L',
                'precautions_en'    => 'Spray in the morning or evening. Avoid spraying during strong winds. Pre-harvest interval: 7 days.',
                'precautions_hi'    => 'सुबह या शाम को छिड़काव करें। तेज हवाओं के दौरान छिड़काव से बचें। फसल कटाई से पहले का अंतराल: 7 दिन।',
                'precautions_pa'    => 'ਸਵੇਰੇ ਜਾਂ ਸ਼ਾਮ ਨੂੰ ਛਿੜਕਾਅ ਕਰੋ। ਕਟਾਈ ਤੋਂ ਪਹਿਲਾਂ ਦਾ ਅੰਤਰਾਲ: 7 ਦਿਨ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            // Aphid - Biological
            [
                'pest_id'           => 3,
                'method_type'       => 'biological',
                'recommendation_en' => 'Conserve natural predators like ladybird beetles (Coccinella), lacewings, and syrphid flies. Spray neem-based products (Azadirachtin 0.03% EC) @ 3 ml/L water.',
                'recommendation_hi' => 'लेडीबर्ड बीटल (कोसिनेला), लेसविंग और सिरफिड मक्खियों जैसे प्राकृतिक परभक्षियों को संरक्षित करें। नीम आधारित उत्पाद (एजाडिरेक्टिन 0.03% ईसी) @ 3 मिली/लीटर पानी का छिड़काव करें।',
                'recommendation_pa' => 'ਲੇਡੀਬਰਡ ਬੀਟਲ ਵਰਗੇ ਕੁਦਰਤੀ ਸ਼ਿਕਾਰੀਆਂ ਦੀ ਸੰਭਾਲ ਕਰੋ। ਨਿੰਮ ਆਧਾਰਿਤ ਉਤਪਾਦ @ 3 ਮਿਲੀਲੀਟਰ/ਲੀਟਰ ਦਾ ਛਿੜਕਾਅ ਕਰੋ।',
                'dosage'            => 'Azadirachtin 0.03% EC: 3 ml/L water',
                'precautions_en'    => 'Neem products are effective only for soft-bodied insects. Repeat spray every 7-10 days if aphid population persists.',
                'precautions_hi'    => 'नीम उत्पाद केवल नरम शरीर वाले कीड़ों के लिए प्रभावी होते हैं।',
                'precautions_pa'    => 'ਨਿੰਮ ਉਤਪਾਦ ਕੇਵਲ ਨਰਮ ਸਰੀਰ ਵਾਲੇ ਕੀੜਿਆਂ ਲਈ ਪ੍ਰਭਾਵਸ਼ਾਲੀ ਹਨ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            // Fall Armyworm (pest_id=4) - Chemical
            [
                'pest_id'           => 4,
                'method_type'       => 'chemical',
                'recommendation_en' => 'Apply Emamectin Benzoate 5 SG @ 0.4 g/L or Spinetoram 11.7 SC @ 0.5 ml/L as foliar spray when early instar larvae are detected.',
                'recommendation_hi' => 'जब प्रारंभिक चरण के लार्वा का पता चले तो पर्णीय छिड़काव के रूप में एमामेक्टिन बेंजोएट 5 एसजी @ 0.4 ग्राम/लीटर या स्पाइनेटोरम 11.7 एससी @ 0.5 मिली/लीटर लगाएं।',
                'recommendation_pa' => 'ਜਦੋਂ ਸ਼ੁਰੂਆਤੀ ਅਵਸਥਾ ਦੇ ਲਾਰਵੇ ਪਾਏ ਜਾਣ ਤਾਂ ਐਮਾਮੇਕਟਿਨ ਬੈਂਜੋਏਟ 5 ਐਸਜੀ @ 0.4 ਗ੍ਰਾਮ/ਲੀਟਰ ਦਾ ਛਿੜਕਾਅ ਕਰੋ।',
                'dosage'            => 'Emamectin Benzoate 5 SG: 0.4 g/L | Spinetoram 11.7 SC: 0.5 ml/L',
                'precautions_en'    => 'Spray into the whorl (growing point) of the plant for best results. Rotate chemicals to prevent resistance development.',
                'precautions_hi'    => 'सर्वोत्तम परिणामों के लिए पौधे के व्होर्ल (बढ़ती बिंदु) में छिड़काव करें। प्रतिरोध विकास को रोकने के लिए रसायनों को बदलते रहें।',
                'precautions_pa'    => 'ਸਭ ਤੋਂ ਵਧੀਆ ਨਤੀਜਿਆਂ ਲਈ ਪੌਦੇ ਦੇ ਵ੍ਹੋਰਲ ਵਿੱਚ ਛਿੜਕਾਅ ਕਰੋ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            // Fall Armyworm - Biological
            [
                'pest_id'           => 4,
                'method_type'       => 'biological',
                'recommendation_en' => 'Apply Bacillus thuringiensis (Bt) @ 1 kg/ha or Metarhizium anisopliae @ 5 g/L water. Release egg parasitoid Telenomus remus @ 5000/ha.',
                'recommendation_hi' => 'बैसिलस थुरिंगिएन्सिस (Bt) @ 1 किग्रा/हेक्टेयर या मेटारहाइजियम एनीसोप्लिया @ 5 ग्राम/लीटर पानी लगाएं।',
                'recommendation_pa' => 'ਬੈਸੀਲਸ ਥੁਰਿੰਗਿਏਨਸਿਸ (Bt) @ 1 ਕਿਲੋ/ਹੈਕਟੇਅਰ ਲਗਾਓ।',
                'dosage'            => 'Bt: 1 kg/ha | Metarhizium: 5 g/L water',
                'precautions_en'    => 'Apply Bt in the evening as UV light degrades the toxin. Ensure thorough coverage of the whorl area.',
                'precautions_hi'    => 'शाम को Bt लगाएं क्योंकि UV प्रकाश विष को नष्ट कर देता है।',
                'precautions_pa'    => 'Bt ਨੂੰ ਸ਼ਾਮ ਨੂੰ ਲਗਾਓ ਕਿਉਂਕਿ UV ਪ੍ਰਕਾਸ਼ ਜ਼ਹਿਰ ਨੂੰ ਨਸ਼ਟ ਕਰ ਦਿੰਦਾ ਹੈ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            // Termite (pest_id=5) - Chemical
            [
                'pest_id'           => 5,
                'method_type'       => 'chemical',
                'recommendation_en' => 'Drench soil with Chlorpyrifos 20 EC @ 4 L/ha at sowing time. For standing crop, apply Chlorpyrifos @ 3 ml/L water as soil drench near roots.',
                'recommendation_hi' => 'बुवाई के समय क्लोरपाइरीफोस 20 ईसी @ 4 लीटर/हेक्टेयर से मिट्टी की ड्रेंचिंग करें।',
                'recommendation_pa' => 'ਬਿਜਾਈ ਵੇਲੇ ਕਲੋਰਪਾਈਰੀਫੋਸ 20 ਈਸੀ @ 4 ਲੀਟਰ/ਹੈਕਟੇਅਰ ਨਾਲ ਮਿੱਟੀ ਨੂੰ ਡ੍ਰੈਂਚ ਕਰੋ।',
                'dosage'            => 'Chlorpyrifos 20 EC: 3-4 ml/L water (soil drench)',
                'precautions_en'    => 'Ensure good soil moisture before application. Keep children and animals away from treated areas for 48 hours.',
                'precautions_hi'    => 'आवेदन से पहले मिट्टी में अच्छी नमी सुनिश्चित करें। 48 घंटे के लिए बच्चों और जानवरों को उपचारित क्षेत्रों से दूर रखें।',
                'precautions_pa'    => 'ਲਾਗੂ ਕਰਨ ਤੋਂ ਪਹਿਲਾਂ ਮਿੱਟੀ ਵਿੱਚ ਚੰਗੀ ਨਮੀ ਯਕੀਨੀ ਕਰੋ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
            // Termite - Cultural
            [
                'pest_id'           => 5,
                'method_type'       => 'cultural',
                'recommendation_en' => 'Remove crop residues and decomposed wood from fields before sowing. Deep ploughing in summer to expose termite colonies to sun. Maintain proper soil moisture to discourage termite activity.',
                'recommendation_hi' => 'बुवाई से पहले खेतों से फसल अवशेष और सड़ी लकड़ी हटाएं। गर्मियों में गहरी जुताई करें।',
                'recommendation_pa' => 'ਬਿਜਾਈ ਤੋਂ ਪਹਿਲਾਂ ਖੇਤਾਂ ਤੋਂ ਫਸਲ ਦੀਆਂ ਰਹਿੰਦ-ਖੂੰਹਦ ਹਟਾਓ। ਗਰਮੀਆਂ ਵਿੱਚ ਡੂੰਘੀ ਵਾਹੀ ਕਰੋ।',
                'dosage'            => null,
                'precautions_en'    => 'Do not leave dead plant material in the field as it serves as food for termites.',
                'precautions_hi'    => 'खेत में मृत पौधे की सामग्री न छोड़ें क्योंकि यह दीमक के लिए भोजन का काम करती है।',
                'precautions_pa'    => 'ਖੇਤ ਵਿੱਚ ਮਰੀ ਪੌਦੇ ਦੀ ਸਮੱਗਰੀ ਨਾ ਛੱਡੋ।',
                'created_at'        => now(),
                'updated_at'        => now(),
            ],
        ]);

        // ─── Advisory Posts ───────────────────────────────────────────────────
        DB::table('advisory_posts')->insert([
            [
                'title_en'     => 'Kharif Season Pest Alert: Brown Planthopper Outbreak in Rice',
                'title_hi'     => 'खरीफ मौसम कीट सतर्कता: चावल में भूरे फुदके का प्रकोप',
                'title_pa'     => 'ਖਰੀਫ਼ ਸੀਜ਼ਨ ਕੀੜੇ ਚੇਤਾਵਨੀ: ਚੌਲਾਂ ਵਿੱਚ ਭੂਰੇ ਪਲਾਂਟਹੌਪਰ ਦਾ ਫੈਲਾਅ',
                'content_en'   => "Farmers in the Kharif season are advised to be vigilant against Brown Planthopper (BPH) outbreaks in rice fields.\n\nKey monitoring tips:\n- Check the base of rice plants weekly for BPH nymphs and adults\n- Look for circular patches of yellowing/wilting plants (hopperburn)\n- Use a white tray or sweep net to sample pest populations\n\nAction thresholds:\n- Apply control measures when 10-20 BPH per hill are observed\n- Use Imidacloprid or Thiamethoxam at recommended doses\n- Conserve natural enemies - avoid broad spectrum pesticides\n\nFor more information, contact your local Krishi Vigyan Kendra (KVK) or agricultural extension officer.",
                'content_hi'   => "खरीफ मौसम में किसानों को चावल के खेतों में भूरे फुदके (BPH) के प्रकोप के प्रति सतर्क रहने की सलाह दी जाती है।\n\nमुख्य निगरानी सुझाव:\n- BPH निम्फ और वयस्कों के लिए साप्ताहिक रूप से चावल के पौधों के आधार की जांच करें\n- पौधों के पीले पड़ने/मुरझाने के गोलाकार धब्बे देखें\n\nक्रिया सीमाएं:\n- जब प्रति पहाड़ी 10-20 BPH देखे जाएं तो नियंत्रण उपाय लागू करें\n- अनुशंसित खुराक पर इमिडाक्लोप्रिड या थायामेथोक्साम का उपयोग करें",
                'content_pa'   => "ਖਰੀਫ਼ ਸੀਜ਼ਨ ਵਿੱਚ ਕਿਸਾਨਾਂ ਨੂੰ ਚੌਲਾਂ ਦੇ ਖੇਤਾਂ ਵਿੱਚ ਭੂਰੇ ਪਲਾਂਟਹੌਪਰ ਦੇ ਫੈਲਾਅ ਪ੍ਰਤੀ ਸੁਚੇਤ ਰਹਿਣ ਦੀ ਸਲਾਹ ਦਿੱਤੀ ਜਾਂਦੀ ਹੈ।\n\nਮੁੱਖ ਨਿਗਰਾਨੀ ਸੁਝਾਅ:\n- BPH ਨਿੰਫਾਂ ਅਤੇ ਬਾਲਗਾਂ ਲਈ ਚੌਲਾਂ ਦੇ ਪੌਦਿਆਂ ਦੇ ਅਧਾਰ ਦੀ ਹਫ਼ਤਾਵਾਰ ਜਾਂਚ ਕਰੋ\n- ਕਾਰਵਾਈ ਸੀਮਾਵਾਂ: ਜਦੋਂ ਪ੍ਰਤੀ ਟੁੱਡ 10-20 BPH ਦੇਖੇ ਜਾਣ ਤਾਂ ਨਿਯੰਤਰਣ ਉਪਾਅ ਲਾਗੂ ਕਰੋ",
                'image'        => null,
                'published_at' => now()->subDays(5),
                'created_at'   => now()->subDays(5),
                'updated_at'   => now()->subDays(5),
            ],
            [
                'title_en'     => 'Fall Armyworm Management in Maize: Integrated Pest Management Guide',
                'title_hi'     => 'मक्का में फॉल आर्मीवर्म प्रबंधन: एकीकृत कीट प्रबंधन गाइड',
                'title_pa'     => 'ਮੱਕੀ ਵਿੱਚ ਫਾਲ ਆਰਮੀਵਰਮ ਪ੍ਰਬੰਧਨ: ਏਕੀਕ੍ਰਿਤ ਕੀੜੇ ਪ੍ਰਬੰਧਨ ਗਾਈਡ',
                'content_en'   => "Fall Armyworm (FAW) has emerged as a serious threat to maize production in India. This guide provides an integrated approach to manage this invasive pest.\n\nIdentification:\n- Larvae have a distinctive inverted Y on the head capsule\n- Four spots forming a square on the last abdominal segment\n- Prefer to feed in the whorl and ear\n\nIPM Strategy:\n1. Cultural Control: Early sowing, intercropping with legumes, timely weeding\n2. Mechanical Control: Hand picking of egg masses and early instars\n3. Biological Control: Bacillus thuringiensis (Bt), Metarhizium anisopliae\n4. Chemical Control: Emamectin Benzoate, Spinetoram when infestation is severe\n\nEconomic Threshold: Apply control measures when 5-10% plants show fresh feeding damage.\n\nFor field demonstration and training, contact your Block Agriculture Officer.",
                'content_hi'   => "फॉल आर्मीवर्म (FAW) भारत में मक्का उत्पादन के लिए एक गंभीर खतरा बन गया है। यह गाइड इस आक्रामक कीट के प्रबंधन के लिए एकीकृत दृष्टिकोण प्रदान करती है।\n\nपहचान:\n- लार्वा के सिर पर विशिष्ट उल्टा Y होता है\n- अंतिम उदर खंड पर वर्ग बनाने वाले चार धब्बे\n\nआईपीएम रणनीति:\n1. सांस्कृतिक नियंत्रण: जल्दी बुवाई, फलियों के साथ अंतरफसल\n2. जैविक नियंत्रण: बैसिलस थुरिंगिएन्सिस (Bt), मेटारहाइजियम एनीसोप्लिया\n3. रासायनिक नियंत्रण: गंभीर संक्रमण होने पर एमामेक्टिन बेंजोएट\n\nआर्थिक सीमा: जब 5-10% पौधों में ताजा खाने की क्षति दिखे तो नियंत्रण उपाय लागू करें।",
                'content_pa'   => "ਫਾਲ ਆਰਮੀਵਰਮ (FAW) ਭਾਰਤ ਵਿੱਚ ਮੱਕੀ ਉਤਪਾਦਨ ਲਈ ਇੱਕ ਗੰਭੀਰ ਖ਼ਤਰਾ ਬਣ ਗਿਆ ਹੈ।\n\nਪਛਾਣ:\n- ਲਾਰਵੇ ਦੇ ਸਿਰ \'ਤੇ ਵਿਲੱਖਣ ਉਲਟਾ Y ਹੁੰਦਾ ਹੈ\n- ਆਖਰੀ ਪੇਟ ਦੇ ਹਿੱਸੇ \'ਤੇ ਚੌਕ ਬਣਾਉਂਦੇ ਚਾਰ ਧੱਬੇ\n\nਆਈਪੀਐਮ ਰਣਨੀਤੀ:\n1. ਸੱਭਿਆਚਾਰਕ ਨਿਯੰਤਰਣ: ਜਲਦੀ ਬਿਜਾਈ\n2. ਜੈਵਿਕ ਨਿਯੰਤਰਣ: ਬੈਸੀਲਸ ਥੁਰਿੰਗਿਏਨਸਿਸ (Bt)\n3. ਰਸਾਇਣਕ ਨਿਯੰਤਰਣ: ਗੰਭੀਰ ਸੰਕ੍ਰਮਣ ਹੋਣ \'ਤੇ ਐਮਾਮੇਕਟਿਨ ਬੈਂਜੋਏਟ",
                'image'        => null,
                'published_at' => now()->subDays(2),
                'created_at'   => now()->subDays(2),
                'updated_at'   => now()->subDays(2),
            ],
        ]);
    }
}
