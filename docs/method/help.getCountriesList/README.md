[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getCountriesList

# help.getCountriesList

Get name, ISO code, localized name and phone codes/patterns of all available countries

```tl
help.getCountriesList#735787a8 lang_code:string hash:int = help.CountriesList;
```

* ID : `#735787a8`
* Schema : API , Layer 233
* Added : [Layer 118](../../layer/118/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getCountriesList/](https://tl.liveproto.dev/method/help.getCountriesList/)
* Telegram docs : [core.telegram.org/method/help.getCountriesList](https://core.telegram.org/method/help.getCountriesList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `lang_code` | `string` | Required | Language code of the current user |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`help.CountriesList`](../../type/help.CountriesList/README.md)

Constructors that can be returned : [`help.countriesListNotModified`](../../constructor/help.countriesListNotModified/README.md) , [`help.countriesList`](../../constructor/help.countriesList/README.md)

## Related

[`help.getTimezonesList`](../../method/help.getTimezonesList/README.md)

## Layer history

* [Layer 118](../../layer/118/README.md) : Added
