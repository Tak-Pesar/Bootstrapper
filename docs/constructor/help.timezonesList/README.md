[Overview](../../README.md) / [Constructors](../../constructors.md) / [help](../../constructors.md#help) / timezonesList

# help.timezonesList

Timezone information that may be used elsewhere in the API, such as to set Telegram Business opening hours

```tl
help.timezonesList#7b74ed71 timezones:Vector<Timezone> hash:int = help.TimezonesList;
```

* ID : `#7b74ed71`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/help.timezonesList/](https://tl.liveproto.dev/constructor/help.timezonesList/)
* Telegram docs : [core.telegram.org/constructor/help.timezonesList](https://core.telegram.org/constructor/help.timezonesList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `timezones` | `Vector<`[`Timezone`](../../type/Timezone/README.md)`>` | Required | Timezones |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Type

[`help.TimezonesList`](../../type/help.TimezonesList/README.md)

Other constructors of this type : [`help.timezonesListNotModified`](../../constructor/help.timezonesListNotModified/README.md)

## Related

[`help.timezonesListNotModified`](../../constructor/help.timezonesListNotModified/README.md) , [`help.countriesList`](../../constructor/help.countriesList/README.md) , [`help.countriesListNotModified`](../../constructor/help.countriesListNotModified/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
