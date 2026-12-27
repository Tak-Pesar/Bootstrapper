[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / exportedMessageLink

# exportedMessageLink

Link to a message in a supergroup/channel

```tl
exportedMessageLink#5dab1af4 link:string html:string = ExportedMessageLink;
```

* ID : `#5dab1af4`
* Schema : API , Layer 233
* Added : [Layer 48](../../layer/48/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/exportedMessageLink/](https://tl.liveproto.dev/constructor/exportedMessageLink/)
* Telegram docs : [core.telegram.org/constructor/exportedMessageLink](https://core.telegram.org/constructor/exportedMessageLink)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `link` | `string` | Required | URL |
| `html` | `string` | Required | Embed code |

## Type

[`ExportedMessageLink`](../../type/ExportedMessageLink/README.md)

## Related

[`exportedStoryLink`](../../constructor/exportedStoryLink/README.md) , [`exportedNoPaidMessagesToken`](../../constructor/exportedNoPaidMessagesToken/README.md) , [`messageActionChatJoinedByLink`](../../constructor/messageActionChatJoinedByLink/README.md) , [`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md)

## Layer history

* [Layer 74](../../layer/74/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Added
