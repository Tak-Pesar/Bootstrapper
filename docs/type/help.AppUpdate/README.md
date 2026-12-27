[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / AppUpdate

# help.AppUpdate

Contains info on app update availability

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.AppUpdate/](https://tl.liveproto.dev/type/help.AppUpdate/)
* Telegram docs : [core.telegram.org/type/help.AppUpdate](https://core.telegram.org/type/help.AppUpdate)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.appUpdate`](../../constructor/help.appUpdate/README.md) | `#ccbbce30` | An update is available for the application |
| [`help.noAppUpdate`](../../constructor/help.noAppUpdate/README.md) | `#c45a6536` | No updates are available for the application |

## Signature

```tl
help.appUpdate#ccbbce30 flags:# can_not_skip:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string sticker:flags.3?Document = help.AppUpdate;
help.noAppUpdate#c45a6536 = help.AppUpdate;
```

## Used by

### Returned by 1

[`help.getAppUpdate`](../../method/help.getAppUpdate/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
