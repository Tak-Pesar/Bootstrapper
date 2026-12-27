[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / countryCode

# help.countryCode

Country code and phone number pattern of a specific country

```tl
help.countryCode#4203c5ef flags:# country_code:string prefixes:flags.0?Vector<string> patterns:flags.1?Vector<string> = help.CountryCode;
```

* ID : `#4203c5ef`
* Schema : API , Layer 233
* Added : [Layer 118](../../layer/118/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.countryCode/](https://tl.liveproto.dev/constructor/help.countryCode/)
* Telegram docs : [core.telegram.org/constructor/help.countryCode](https://core.telegram.org/constructor/help.countryCode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `country_code` | `string` | Required | ISO country code |
| `prefixes` | `Vector<string>` | Optional `flags.0` | Possible phone prefixes |
| `patterns` | `Vector<string>` | Optional `flags.1` | Phone patterns: for example, XXX XXX XXX |

## Type

[`help.CountryCode`](../../type/help.CountryCode/README.md)

## Related

[`help.country`](../../constructor/help.country/README.md)

## Layer history

* [Layer 118](../../layer/118/README.md) : Added
