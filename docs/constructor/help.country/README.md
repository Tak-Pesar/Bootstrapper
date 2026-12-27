[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / country

# help.country

Name, ISO code, localized name and phone codes/patterns of a specific country

```tl
help.country#c3878e23 flags:# hidden:flags.0?true iso2:string default_name:string name:flags.1?string country_codes:Vector<help.CountryCode> = help.Country;
```

* ID : `#c3878e23`
* Schema : API , Layer 233
* Added : [Layer 118](../../layer/118/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.country/](https://tl.liveproto.dev/constructor/help.country/)
* Telegram docs : [core.telegram.org/constructor/help.country](https://core.telegram.org/constructor/help.country)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `hidden` | `true` | Flag `flags.0` | Whether this country should not be shown in the list |
| `iso2` | `string` | Required | ISO code of country |
| `default_name` | `string` | Required | Name of the country in the country's language |
| `name` | `string` | Optional `flags.1` | Name of the country in the user's language, if different from the original name |
| `country_codes` | `Vector<`[`help.CountryCode`](../../type/help.CountryCode/README.md)`>` | Required | Phone codes/patterns |

## Type

[`help.Country`](../../type/help.Country/README.md)

## Related

[`help.countryCode`](../../constructor/help.countryCode/README.md)

## Layer history

* [Layer 118](../../layer/118/README.md) : Added
