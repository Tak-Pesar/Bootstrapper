[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageEntityTextUrl

# messageEntityTextUrl

Message entity representing a text url: for in-text urls like https://google.com use [messageEntityUrl](../../constructor/messageEntityUrl/README.md)

```tl
messageEntityTextUrl#76a6d327 offset:int length:int url:string = MessageEntity;
```

* ID : `#76a6d327`
* Schema : API , Layer 233
* Added : [Layer 34](../../layer/34/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageEntityTextUrl/](https://tl.liveproto.dev/constructor/messageEntityTextUrl/)
* Telegram docs : [core.telegram.org/constructor/messageEntityTextUrl](https://core.telegram.org/constructor/messageEntityTextUrl)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `int` | Required | Offset of message entity within message (in UTF-16 code units) |
| `length` | `int` | Required | Length of message entity within message (in UTF-16 code units) |
| `url` | `string` | Required | The actual URL |

## Type

[`MessageEntity`](../../type/MessageEntity/README.md)

Other constructors of this type : [`messageEntityUnknown`](../../constructor/messageEntityUnknown/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md) , [`messageEntityBotCommand`](../../constructor/messageEntityBotCommand/README.md) , [`messageEntityUrl`](../../constructor/messageEntityUrl/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityItalic`](../../constructor/messageEntityItalic/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityPre`](../../constructor/messageEntityPre/README.md) , [`messageEntityMentionName`](../../constructor/messageEntityMentionName/README.md) , [`inputMessageEntityMentionName`](../../constructor/inputMessageEntityMentionName/README.md) , [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityUnderline`](../../constructor/messageEntityUnderline/README.md) , [`messageEntityStrike`](../../constructor/messageEntityStrike/README.md) , [`messageEntityBankCard`](../../constructor/messageEntityBankCard/README.md) , [`messageEntitySpoiler`](../../constructor/messageEntitySpoiler/README.md) , [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityFormattedDate`](../../constructor/messageEntityFormattedDate/README.md) , [`messageEntityDiffInsert`](../../constructor/messageEntityDiffInsert/README.md) , [`messageEntityDiffReplace`](../../constructor/messageEntityDiffReplace/README.md) , [`messageEntityDiffDelete`](../../constructor/messageEntityDiffDelete/README.md) , [`messageEntityTonAddress`](../../constructor/messageEntityTonAddress/README.md)

## Related

[`messageEntityUrl`](../../constructor/messageEntityUrl/README.md) , [`textUrl`](../../constructor/textUrl/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md)

## Layer history

* [Layer 34](../../layer/34/README.md) : Added
