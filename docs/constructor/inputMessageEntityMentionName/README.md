[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputMessageEntityMentionName

# inputMessageEntityMentionName

Message entity that can be used to create a user user mention: received mentions use the [messageEntityMentionName](../../constructor/messageEntityMentionName/README.md) constructor, instead

```tl
inputMessageEntityMentionName#208e68c9 offset:int length:int user_id:InputUser = MessageEntity;
```

* ID : `#208e68c9`
* Schema : API , Layer 233
* Added : [Layer 52](../../layer/52/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputMessageEntityMentionName/](https://tl.liveproto.dev/constructor/inputMessageEntityMentionName/)
* Telegram docs : [core.telegram.org/constructor/inputMessageEntityMentionName](https://core.telegram.org/constructor/inputMessageEntityMentionName)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `offset` | `int` | Required | Offset of message entity within message (in UTF-16 code units) |
| `length` | `int` | Required | Length of message entity within message (in UTF-16 code units) |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required | Identifier of the user that was mentioned |

## Type

[`MessageEntity`](../../type/MessageEntity/README.md)

Other constructors of this type : [`messageEntityUnknown`](../../constructor/messageEntityUnknown/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md) , [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md) , [`messageEntityBotCommand`](../../constructor/messageEntityBotCommand/README.md) , [`messageEntityUrl`](../../constructor/messageEntityUrl/README.md) , [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) , [`messageEntityBold`](../../constructor/messageEntityBold/README.md) , [`messageEntityItalic`](../../constructor/messageEntityItalic/README.md) , [`messageEntityCode`](../../constructor/messageEntityCode/README.md) , [`messageEntityPre`](../../constructor/messageEntityPre/README.md) , [`messageEntityTextUrl`](../../constructor/messageEntityTextUrl/README.md) , [`messageEntityMentionName`](../../constructor/messageEntityMentionName/README.md) , [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md) , [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) , [`messageEntityUnderline`](../../constructor/messageEntityUnderline/README.md) , [`messageEntityStrike`](../../constructor/messageEntityStrike/README.md) , [`messageEntityBankCard`](../../constructor/messageEntityBankCard/README.md) , [`messageEntitySpoiler`](../../constructor/messageEntitySpoiler/README.md) , [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) , [`messageEntityFormattedDate`](../../constructor/messageEntityFormattedDate/README.md) , [`messageEntityDiffInsert`](../../constructor/messageEntityDiffInsert/README.md) , [`messageEntityDiffReplace`](../../constructor/messageEntityDiffReplace/README.md) , [`messageEntityDiffDelete`](../../constructor/messageEntityDiffDelete/README.md) , [`messageEntityTonAddress`](../../constructor/messageEntityTonAddress/README.md)

## Related

[`messageEntityMentionName`](../../constructor/messageEntityMentionName/README.md) , [`messageEntityMention`](../../constructor/messageEntityMention/README.md) , [`inputMessagesFilterMyMentions`](../../constructor/inputMessagesFilterMyMentions/README.md) , [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputMessagePinned`](../../constructor/inputMessagePinned/README.md) , [`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md)

## Layer history

* [Layer 52](../../layer/52/README.md) : Added
