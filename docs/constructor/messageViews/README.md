[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageViews

# messageViews

View, forward counter + info about replies of a specific message

```tl
messageViews#455b853d flags:# views:flags.0?int forwards:flags.1?int replies:flags.2?MessageReplies = MessageViews;
```

* ID : `#455b853d`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageViews/](https://tl.liveproto.dev/constructor/messageViews/)
* Telegram docs : [core.telegram.org/constructor/messageViews](https://core.telegram.org/constructor/messageViews)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `views` | `int` | Optional `flags.0` | View count of message |
| `forwards` | `int` | Optional `flags.1` | Forward count of message |
| `replies` | [`MessageReplies`](../../type/MessageReplies/README.md) | Optional `flags.2` | Reply and thread information of message |

## Type

[`MessageViews`](../../type/MessageViews/README.md)

## Related

[`updateChannelMessageViews`](../../constructor/updateChannelMessageViews/README.md) , [`webViewMessageSent`](../../constructor/webViewMessageSent/README.md) , [`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageActionWebViewDataSent`](../../constructor/messageActionWebViewDataSent/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
