<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Mariage',
                'description' => 'Des lieux féeriques pour le plus beau jour de votre vie.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAwvmAV6u71bGOqnfh1X1Pn9TeohLjd5izEqKIstEFlEHltKE8kvcfFloEtW-pWTLLqdXMj1exBAay5wSC3r0MxDMG082_NfELRh2pVVys6QcIIASFSngZh6c_ChL2m7tmsmiepSn8GBu_o_uf48jl41wCXGtGGVgdN7yT4zxUXfuCGE5gJKLWhJxoBPSUo78w-wlZ7gr489wzavymUx6MsD0kJqBc50Gp5qorHd5A8AEuh63542f9fFJhoSZwIslFN6KbkVpfVhm8',
            ],
            [
                'name' => 'Conférence',
                'description' => 'Des espaces professionnels pour vos séminaires et congrès.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC8R2B3CguGMNF0BEKavJ8tvG70BQHF4FwAEPT1a6dFWWQl-T627XLc-ZqavVSUjdjHOf0DIOwMU7A3wlynqiXeJ_lxcia17Kc3_YwzVqv2p3QHek2VPKe7OEk9uIv9pvhttNh76xIr7eqqNZDLcIiUsxoxnMbVTPB1n4TBfgzTT2Gg4jvOsKF9U1T7dbMJQCi5W3p0Xcvh76fFpWHnF8gIJePAIQ5HimWPOF6PN06DRegif-ETK_oOQPXTqrcgz-O81KzjZA_deRQ',
            ],
            [
                'name' => 'Anniversaire',
                'description' => 'Fêtez votre anniversaire dans un cadre inoubliable.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC_YaCeVPjXcUO7Cr2BKW9RN2E9wSq5ZKjv34-2AOc3opopzkCDqmvx6hi6ZNHsfyTWU3S170gKeih_Y2bWyZxp7hS6knC_0jNjwL3iZEzo8CkYOxFt0kAl_QzupK8ZHE8W_Im2WYFbP72zzlTSSVwn0zrGBI3rc280w0ylSV-Z3Rnlshb1ND75TXUE1KANGPDjE_EVEb6fpRVw0j95rjfTeERlbs-KLc_rMyhiAccDgFOtVCFv7Rge8NB7f6QnhNLZPzaQgyqTuhM',
            ],
            [
                'name' => 'Soirée Privée',
                'description' => 'Des lieux exclusifs pour vos soirées entre amis ou collègues.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCt2rboRMeMaeFAK4A3RDkoU94_svMJrXBsUcrSCjyhFsVGFLC0kwkWLKTJR_N9hUHuRm7TuYpg8Z2cYyV8DA_oLJSt9c6K9TTK3ACsIalkGVJ9oekobNgQk9-zLEiEPlQcuYocvYHPEqYy7fRoeyXPr2bG9uQVVmb8O68OIucSLdrsIhFyv-slLtb571XCRS1-sSaBBenjV17Gwo4t0vHEnkciPSnESin3Y88BkACvd65hqrxsZsE31A9SGEFXROAGaVpNvNjYPBE',
            ],
            [
                'name' => 'Gala',
                'description' => 'Élégance et prestige pour vos dîners de gala.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDEBNbAH1DaG9HbNZiG4MxYGtLlBWyvUbVh8TLWm314c1l44Pbj2X0goVptxEPlpRkWrkSayzwsiUzPBRXl66zfJeQ3ngg24QVBQ_evFOXoZ0A5jl24vkvth7sxoxiWmCGuV0BYAvgqBKt6SvKalBfTElvfID1lQruSk0uS4JzZ1Mz67zZ4AXcdrZInsOqb1eXV95qB_1iSGW2S3517abC4hOkoapxVsby0CS8YAUdXb3uOso-cVxc475tJ0PML-aXDTuJNdc1f5YI',
            ],
            [
                'name' => 'Séminaire',
                'description' => 'Salles de réunion équipées pour travailler efficacement.',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
            [
                'name' => 'Cocktail',
                'description' => 'Terrasses et jardins pour vos cocktails en plein air.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuA8VkzBprs3ctrkyV4MNms4-3_4ZNNuuLRwukmtfntjji7CVN3dUwxTu6PgtYZX8734YCATP8cKVrMmN-Bp0gSB7jt2Jo8rnya9vv1PJNwRtKXWcQ-xXrOkKkW1aSUOnMv3lzSCYFGon7PKXjymnmm5K7f7nmzJv7I11J90ZKEdiQKmhn_14R5ZpYwlLKfnvcHKahvfA2uhCM2Suq1i5sd0hJyaHq-Jh3ADqyH1FuKzfV96NPk2Rt2X0_ASMSYw0d7KqsBzEhjl2aY',
            ],
            [
                'name' => 'Shooting Photo',
                'description' => 'Studios et lofts lumineux pour vos shootings.',
                'image' => 'https://images.unsplash.com/photo-1590059530493-4cb70678d8a7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80',
            ],
            [
                'name' => 'Concert',
                'description' => 'Salles de spectacle avec acoustique exceptionnelle.',
                'image' => 'https://images.unsplash.com/photo-1514525253440-b393452e8d26?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
            [
                'name' => 'Exposition',
                'description' => 'Galeries d\'art pour exposer vos œuvres.',
                'image' => 'https://images.unsplash.com/photo-1536924940846-227afb31e2a5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
