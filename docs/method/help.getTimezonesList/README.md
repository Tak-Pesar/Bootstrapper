[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / getTimezonesList

# help.getTimezonesList

Returns timezone information that may be used elsewhere in the API, such as to set Telegram Business opening hours

```tl
help.getTimezonesList#49b30240 hash:int = help.TimezonesList;
```

* ID : `#49b30240`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.getTimezonesList/](https://tl.liveproto.dev/method/help.getTimezonesList/)
* Telegram docs : [core.telegram.org/method/help.getTimezonesList](https://core.telegram.org/method/help.getTimezonesList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `int` | Required | Hash used for caching, for more info click here |

## Result

[`help.TimezonesList`](../../type/help.TimezonesList/README.md)

Constructors that can be returned : [`help.timezonesListNotModified`](../../constructor/help.timezonesListNotModified/README.md) , [`help.timezonesList`](../../constructor/help.timezonesList/README.md)

## Related

[`help.getCountriesList`](../../method/help.getCountriesList/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
