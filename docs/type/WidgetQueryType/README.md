[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / WidgetQueryType

# WidgetQueryType

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/WidgetQueryType/](https://tl.liveproto.dev/type/WidgetQueryType/)
* Telegram docs : [core.telegram.org/type/WidgetQueryType](https://core.telegram.org/type/WidgetQueryType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`widgetQueryTypeData`](../../constructor/widgetQueryTypeData/README.md) | `#16d8cf0b` |  |
| [`widgetQueryTypeSignData`](../../constructor/widgetQueryTypeSignData/README.md) | `#192047dc` |  |
| [`widgetQueryTypeSentTransaction`](../../constructor/widgetQueryTypeSentTransaction/README.md) | `#ff3b33b4` |  |

## Signature

```tl
widgetQueryTypeData#16d8cf0b flags:# with_wallet:flags.0?true = WidgetQueryType;
widgetQueryTypeSignData#192047dc wallet:UserWallet sign_data:DataJSON = WidgetQueryType;
widgetQueryTypeSentTransaction#ff3b33b4 wallet:UserWallet msg_hash:string = WidgetQueryType;
```

## Used by

### Accepted by 1

[`messages.getBotWidgetQueryAnswer`](../../method/messages.getBotWidgetQueryAnswer/README.md)

### Contained in 3

[`updateBotWidgetCopyQuery`](../../constructor/updateBotWidgetCopyQuery/README.md) , [`updateBotWidgetQuery`](../../constructor/updateBotWidgetQuery/README.md) , [`updateInlineBotWidgetQuery`](../../constructor/updateInlineBotWidgetQuery/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
