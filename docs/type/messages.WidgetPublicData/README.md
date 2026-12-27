[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / WidgetPublicData

# messages.WidgetPublicData

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.WidgetPublicData/](https://tl.liveproto.dev/type/messages.WidgetPublicData/)
* Telegram docs : [core.telegram.org/type/messages.WidgetPublicData](https://core.telegram.org/type/messages.WidgetPublicData)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.widgetPublicDataNotModified`](../../constructor/messages.widgetPublicDataNotModified/README.md) | `#b9196e57` |  |
| [`messages.widgetPublicData`](../../constructor/messages.widgetPublicData/README.md) | `#04493bff` |  |

## Signature

```tl
messages.widgetPublicDataNotModified#b9196e57 period:int = messages.WidgetPublicData;
messages.widgetPublicData#4493bff hash:long data:string period:int = messages.WidgetPublicData;
```

## Used by

### Returned by 1

[`messages.getWidgetPublicData`](../../method/messages.getWidgetPublicData/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
