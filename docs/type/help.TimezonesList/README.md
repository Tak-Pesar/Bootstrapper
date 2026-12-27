[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / TimezonesList

# help.TimezonesList

Timezone information that may be used elsewhere in the API, such as to set Telegram Business opening hours

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.TimezonesList/](https://tl.liveproto.dev/type/help.TimezonesList/)
* Telegram docs : [core.telegram.org/type/help.TimezonesList](https://core.telegram.org/type/help.TimezonesList)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.timezonesListNotModified`](../../constructor/help.timezonesListNotModified/README.md) | `#970708cc` | The timezone list has not changed |
| [`help.timezonesList`](../../constructor/help.timezonesList/README.md) | `#7b74ed71` | Timezone information that may be used elsewhere in the API, such as to set Telegram Business opening hours |

## Signature

```tl
help.timezonesListNotModified#970708cc = help.TimezonesList;
help.timezonesList#7b74ed71 timezones:Vector<Timezone> hash:int = help.TimezonesList;
```

## Used by

### Returned by 1

[`help.getTimezonesList`](../../method/help.getTimezonesList/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
