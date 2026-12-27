[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / CountriesList

# help.CountriesList

Name, ISO code, localized name and phone codes/patterns of all available countries

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.CountriesList/](https://tl.liveproto.dev/type/help.CountriesList/)
* Telegram docs : [core.telegram.org/type/help.CountriesList](https://core.telegram.org/type/help.CountriesList)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.countriesListNotModified`](../../constructor/help.countriesListNotModified/README.md) | `#93cc1f32` | The country list has not changed |
| [`help.countriesList`](../../constructor/help.countriesList/README.md) | `#87d0759e` | Name, ISO code, localized name and phone codes/patterns of all available countries |

## Signature

```tl
help.countriesListNotModified#93cc1f32 = help.CountriesList;
help.countriesList#87d0759e countries:Vector<help.Country> hash:int = help.CountriesList;
```

## Used by

### Returned by 1

[`help.getCountriesList`](../../method/help.getCountriesList/README.md)

## Layer history

* [Layer 118](../../layer/118/README.md) : Added
