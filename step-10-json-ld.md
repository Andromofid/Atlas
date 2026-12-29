# Step 10 rendered JSON-LD

Captured from Laravel responses against an isolated in-memory database. The example origin and excursion are test fixtures. The fixture price has no verification entry.

## /en

```json
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@id": "https://nuvora.test/#organization",
            "@type": "Organization",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "logo": "https://nuvora.test/images/logo.svg"
        },
        {
            "@id": "https://nuvora.test/#website",
            "@type": "WebSite",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "inLanguage": [
                "en",
                "fr"
            ],
            "publisher": {
                "@id": "https://nuvora.test/#organization"
            }
        },
        {
            "@type": "ItemList",
            "@id": "https://nuvora.test/en#excursions",
            "name": "Our Excursions from Marrakech",
            "numberOfItems": 1,
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Test Valley",
                    "url": "https://nuvora.test/en/excursions/test-valley"
                }
            ]
        },
        {
            "@type": "WebPage",
            "@id": "https://nuvora.test/en#webpage",
            "url": "https://nuvora.test/en",
            "name": "Private Day Trips from Marrakech | Nuvora Travel",
            "description": "Discover Ourika Valley, the Atlas Mountains and Agafay Desert with a private driver. Enjoy hotel pickup and pay on the day.",
            "inLanguage": "en",
            "isPartOf": {
                "@id": "https://nuvora.test/#website"
            },
            "mainEntity": {
                "@id": "https://nuvora.test/en#excursions"
            }
        }
    ]
}
```

## /en/contact

```json
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@id": "https://nuvora.test/#organization",
            "@type": "Organization",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "logo": "https://nuvora.test/images/logo.svg"
        },
        {
            "@id": "https://nuvora.test/#website",
            "@type": "WebSite",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "inLanguage": [
                "en",
                "fr"
            ],
            "publisher": {
                "@id": "https://nuvora.test/#organization"
            }
        },
        {
            "@id": "https://nuvora.test/en/contact#breadcrumb",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "https://nuvora.test/en"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Contact",
                    "item": "https://nuvora.test/en/contact"
                }
            ]
        },
        {
            "@type": "ContactPage",
            "@id": "https://nuvora.test/en/contact#webpage",
            "url": "https://nuvora.test/en/contact",
            "name": "Contact | Nuvora Travel",
            "description": "Questions about an excursion from Marrakech? Send us a message or write on WhatsApp.",
            "inLanguage": "en",
            "isPartOf": {
                "@id": "https://nuvora.test/#website"
            },
            "breadcrumb": {
                "@id": "https://nuvora.test/en/contact#breadcrumb"
            },
            "about": {
                "@id": "https://nuvora.test/#organization"
            }
        }
    ]
}
```

## /en/excursions/test-valley

```json
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@id": "https://nuvora.test/#organization",
            "@type": "Organization",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "logo": "https://nuvora.test/images/logo.svg"
        },
        {
            "@id": "https://nuvora.test/#website",
            "@type": "WebSite",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "inLanguage": [
                "en",
                "fr"
            ],
            "publisher": {
                "@id": "https://nuvora.test/#organization"
            }
        },
        {
            "@id": "https://nuvora.test/en/excursions/test-valley#breadcrumb",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "https://nuvora.test/en"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Test Valley",
                    "item": "https://nuvora.test/en/excursions/test-valley"
                }
            ]
        },
        {
            "@type": "TouristTrip",
            "@id": "https://nuvora.test/#trip-1",
            "name": "Test Valley",
            "description": "A private trip.",
            "url": "https://nuvora.test/en/excursions/test-valley",
            "provider": {
                "@id": "https://nuvora.test/#organization"
            }
        },
        {
            "@type": "WebPage",
            "@id": "https://nuvora.test/en/excursions/test-valley#webpage",
            "url": "https://nuvora.test/en/excursions/test-valley",
            "name": "Test Valley – Private Trip from Marrakech | Nuvora Travel",
            "description": "A private trip.",
            "inLanguage": "en",
            "isPartOf": {
                "@id": "https://nuvora.test/#website"
            },
            "breadcrumb": {
                "@id": "https://nuvora.test/en/excursions/test-valley#breadcrumb"
            },
            "mainEntity": {
                "@id": "https://nuvora.test/#trip-1"
            }
        }
    ]
}
```

## /fr

```json
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@id": "https://nuvora.test/#organization",
            "@type": "Organization",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "logo": "https://nuvora.test/images/logo.svg"
        },
        {
            "@id": "https://nuvora.test/#website",
            "@type": "WebSite",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "inLanguage": [
                "en",
                "fr"
            ],
            "publisher": {
                "@id": "https://nuvora.test/#organization"
            }
        },
        {
            "@type": "ItemList",
            "@id": "https://nuvora.test/fr#excursions",
            "name": "Nos excursions au départ de Marrakech",
            "numberOfItems": 1,
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Vallée test",
                    "url": "https://nuvora.test/fr/excursions/test-valley"
                }
            ]
        },
        {
            "@type": "WebPage",
            "@id": "https://nuvora.test/fr#webpage",
            "url": "https://nuvora.test/fr",
            "name": "Excursions privées au départ de Marrakech | Nuvora Travel",
            "description": "Découvrez la vallée de l’Ourika, les montagnes de l’Atlas et le désert d’Agafay avec un chauffeur privé. Prise en charge à votre hôtel.",
            "inLanguage": "fr",
            "isPartOf": {
                "@id": "https://nuvora.test/#website"
            },
            "mainEntity": {
                "@id": "https://nuvora.test/fr#excursions"
            }
        }
    ]
}
```

## /fr/contact

```json
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@id": "https://nuvora.test/#organization",
            "@type": "Organization",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "logo": "https://nuvora.test/images/logo.svg"
        },
        {
            "@id": "https://nuvora.test/#website",
            "@type": "WebSite",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "inLanguage": [
                "en",
                "fr"
            ],
            "publisher": {
                "@id": "https://nuvora.test/#organization"
            }
        },
        {
            "@id": "https://nuvora.test/fr/contact#breadcrumb",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Accueil",
                    "item": "https://nuvora.test/fr"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Contact",
                    "item": "https://nuvora.test/fr/contact"
                }
            ]
        },
        {
            "@type": "ContactPage",
            "@id": "https://nuvora.test/fr/contact#webpage",
            "url": "https://nuvora.test/fr/contact",
            "name": "Contact | Nuvora Travel",
            "description": "Une question sur une excursion au départ de Marrakech ? Envoyez-nous un message ou écrivez-nous sur WhatsApp.",
            "inLanguage": "fr",
            "isPartOf": {
                "@id": "https://nuvora.test/#website"
            },
            "breadcrumb": {
                "@id": "https://nuvora.test/fr/contact#breadcrumb"
            },
            "about": {
                "@id": "https://nuvora.test/#organization"
            }
        }
    ]
}
```

## /fr/excursions/test-valley

```json
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@id": "https://nuvora.test/#organization",
            "@type": "Organization",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "logo": "https://nuvora.test/images/logo.svg"
        },
        {
            "@id": "https://nuvora.test/#website",
            "@type": "WebSite",
            "name": "Nuvora Travel",
            "url": "https://nuvora.test/",
            "inLanguage": [
                "en",
                "fr"
            ],
            "publisher": {
                "@id": "https://nuvora.test/#organization"
            }
        },
        {
            "@id": "https://nuvora.test/fr/excursions/test-valley#breadcrumb",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Accueil",
                    "item": "https://nuvora.test/fr"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Vallée test",
                    "item": "https://nuvora.test/fr/excursions/test-valley"
                }
            ]
        },
        {
            "@type": "TouristTrip",
            "@id": "https://nuvora.test/#trip-1",
            "name": "Vallée test",
            "description": "Une excursion privée.",
            "url": "https://nuvora.test/fr/excursions/test-valley",
            "provider": {
                "@id": "https://nuvora.test/#organization"
            }
        },
        {
            "@type": "WebPage",
            "@id": "https://nuvora.test/fr/excursions/test-valley#webpage",
            "url": "https://nuvora.test/fr/excursions/test-valley",
            "name": "Vallée test – Excursion privée depuis Marrakech | Nuvora Travel",
            "description": "Une excursion privée.",
            "inLanguage": "fr",
            "isPartOf": {
                "@id": "https://nuvora.test/#website"
            },
            "breadcrumb": {
                "@id": "https://nuvora.test/fr/excursions/test-valley#breadcrumb"
            },
            "mainEntity": {
                "@id": "https://nuvora.test/#trip-1"
            }
        }
    ]
}
```
