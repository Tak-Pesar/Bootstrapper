[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / Country

# help.Country

Name, ISO code, localized name and phone codes/patterns of a specific country

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.Country/](https://tl.liveproto.dev/type/help.Country/)
* Telegram docs : [core.telegram.org/type/help.Country](https://core.telegram.org/type/help.Country)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.country`](../../constructor/help.country/README.md) | `#c3878e23` | Name, ISO code, localized name and phone codes/patterns of a specific country |

## Signature

```tl
help.country#c3878e23 flags:# hidden:flags.0?true iso2:string default_name:string name:flags.1?string country_codes:Vector<help.CountryCode> = help.Country;
```

## Used by

### Contained in 1

[`help.countriesList`](../../constructor/help.countriesList/README.md)

## Layer history

* [Layer 118](../../layer/118/README.md) : Added
