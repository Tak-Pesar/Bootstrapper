[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / MessageEntity

# MessageEntity

Message entities, representing styled text in a message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/MessageEntity/](https://tl.liveproto.dev/type/MessageEntity/)
* Telegram docs : [core.telegram.org/type/MessageEntity](https://core.telegram.org/type/MessageEntity)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messageEntityUnknown`](../../constructor/messageEntityUnknown/README.md) | `#bb92ba95` | Unknown message entity |
| [`messageEntityMention`](../../constructor/messageEntityMention/README.md) | `#fa04579d` | Message entity mentioning a user by @username; messageEntityMentionName can also be used to mention users by their ID |
| [`messageEntityHashtag`](../../constructor/messageEntityHashtag/README.md) | `#6f635b0d` | \#hashtag message entity |
| [`messageEntityBotCommand`](../../constructor/messageEntityBotCommand/README.md) | `#6cef8ac7` | Message entity representing a bot /command |
| [`messageEntityUrl`](../../constructor/messageEntityUrl/README.md) | `#6ed02538` | Message entity representing an in-text url: https://google.com; for text urls, use messageEntityTextUrl |
| [`messageEntityEmail`](../../constructor/messageEntityEmail/README.md) | `#64e475c2` | Message entity representing an email@example.com |
| [`messageEntityBold`](../../constructor/messageEntityBold/README.md) | `#bd610bc9` | Message entity representing bold text |
| [`messageEntityItalic`](../../constructor/messageEntityItalic/README.md) | `#826f8b60` | Message entity representing italic text |
| [`messageEntityCode`](../../constructor/messageEntityCode/README.md) | `#28a20571` | Message entity representing a codeblock |
| [`messageEntityPre`](../../constructor/messageEntityPre/README.md) | `#73924be0` | Message entity representing a preformatted codeblock, allowing the user to specify a programming language for the codeblock |
| [`messageEntityTextUrl`](../../constructor/messageEntityTextUrl/README.md) | `#76a6d327` | Message entity representing a text url: for in-text urls like https://google.com use messageEntityUrl |
| [`messageEntityMentionName`](../../constructor/messageEntityMentionName/README.md) | `#dc7b1140` | Message entity representing a user mention: for creating a mention use inputMessageEntityMentionName |
| [`inputMessageEntityMentionName`](../../constructor/inputMessageEntityMentionName/README.md) | `#208e68c9` | Message entity that can be used to create a user user mention: received mentions use the messageEntityMentionName constructor, instead |
| [`messageEntityPhone`](../../constructor/messageEntityPhone/README.md) | `#9b69e34b` | Message entity representing a phone number |
| [`messageEntityCashtag`](../../constructor/messageEntityCashtag/README.md) | `#4c4e743f` | Message entity representing a $cashtag |
| [`messageEntityUnderline`](../../constructor/messageEntityUnderline/README.md) | `#9c4e7e8b` | Message entity representing underlined text |
| [`messageEntityStrike`](../../constructor/messageEntityStrike/README.md) | `#bf0693d4` | Message entity representing strikethrough text |
| [`messageEntityBankCard`](../../constructor/messageEntityBankCard/README.md) | `#761e6af4` | Indicates a credit card number |
| [`messageEntitySpoiler`](../../constructor/messageEntitySpoiler/README.md) | `#32ca960f` | Message entity representing a spoiler |
| [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md) | `#c8cf05f8` |  |
| [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md) | `#f1ccaaac` | Message entity representing a block quote |
| [`messageEntityFormattedDate`](../../constructor/messageEntityFormattedDate/README.md) | `#904ac7c7` | Represents a specific point in time, rendered as specified here |
| [`messageEntityDiffInsert`](../../constructor/messageEntityDiffInsert/README.md) | `#71777116` | Represents an diff addition: render it by simply underlining the specified section and coloring it in green, see here for more info on how to render… |
| [`messageEntityDiffReplace`](../../constructor/messageEntityDiffReplace/README.md) | `#c6c1e5a7` | Represents an diff replacement, render it as follows: |
| [`messageEntityDiffDelete`](../../constructor/messageEntityDiffDelete/README.md) | `#0652c1c5` | Represents an diff deletion: render it by simply underlining the specified section and coloring it in red, see here for more info on how to render di… |
| [`messageEntityTonAddress`](../../constructor/messageEntityTonAddress/README.md) | `#fdabbfcd` |  |

## Signature

```tl
messageEntityUnknown#bb92ba95 offset:int length:int = MessageEntity;
messageEntityMention#fa04579d offset:int length:int = MessageEntity;
messageEntityHashtag#6f635b0d offset:int length:int = MessageEntity;
messageEntityBotCommand#6cef8ac7 offset:int length:int = MessageEntity;
messageEntityUrl#6ed02538 offset:int length:int = MessageEntity;
messageEntityEmail#64e475c2 offset:int length:int = MessageEntity;
messageEntityBold#bd610bc9 offset:int length:int = MessageEntity;
messageEntityItalic#826f8b60 offset:int length:int = MessageEntity;
messageEntityCode#28a20571 offset:int length:int = MessageEntity;
messageEntityPre#73924be0 offset:int length:int language:string = MessageEntity;
messageEntityTextUrl#76a6d327 offset:int length:int url:string = MessageEntity;
messageEntityMentionName#dc7b1140 offset:int length:int user_id:long = MessageEntity;
inputMessageEntityMentionName#208e68c9 offset:int length:int user_id:InputUser = MessageEntity;
messageEntityPhone#9b69e34b offset:int length:int = MessageEntity;
messageEntityCashtag#4c4e743f offset:int length:int = MessageEntity;
messageEntityUnderline#9c4e7e8b offset:int length:int = MessageEntity;
messageEntityStrike#bf0693d4 offset:int length:int = MessageEntity;
messageEntityBankCard#761e6af4 offset:int length:int = MessageEntity;
messageEntitySpoiler#32ca960f offset:int length:int = MessageEntity;
messageEntityCustomEmoji#c8cf05f8 offset:int length:int document_id:long = MessageEntity;
messageEntityBlockquote#f1ccaaac flags:# collapsed:flags.0?true offset:int length:int = MessageEntity;
messageEntityFormattedDate#904ac7c7 flags:# relative:flags.0?true short_time:flags.1?true long_time:flags.2?true short_date:flags.3?true long_date:flags.4?true day_of_week:flags.5?true offset:int length:int date:int = MessageEntity;
messageEntityDiffInsert#71777116 offset:int length:int = MessageEntity;
messageEntityDiffReplace#c6c1e5a7 offset:int length:int old_text:string = MessageEntity;
messageEntityDiffDelete#652c1c5 offset:int length:int = MessageEntity;
messageEntityTonAddress#fdabbfcd offset:int length:int = MessageEntity;
```

## Used by

### Accepted by 12

[`ephemeral.editMessage`](../../method/ephemeral.editMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md) , [`help.editUserInfo`](../../method/help.editUserInfo/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.getWebPagePreview`](../../method/messages.getWebPagePreview/README.md) , [`messages.saveDraft`](../../method/messages.saveDraft/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md) , [`stories.startLive`](../../method/stories.startLive/README.md)

### Contained in 32

[`account.resolvedBusinessChatLinks`](../../constructor/account.resolvedBusinessChatLinks/README.md) , [`botInlineMessageMediaAuto`](../../constructor/botInlineMessageMediaAuto/README.md) , [`botInlineMessageMediaWebPage`](../../constructor/botInlineMessageMediaWebPage/README.md) , [`botInlineMessageText`](../../constructor/botInlineMessageText/README.md) , [`botInlineMessageWidget`](../../constructor/botInlineMessageWidget/README.md) , [`businessChatLink`](../../constructor/businessChatLink/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`help.appUpdate`](../../constructor/help.appUpdate/README.md) , [`help.deepLinkInfo`](../../constructor/help.deepLinkInfo/README.md) , [`help.premiumPromo`](../../constructor/help.premiumPromo/README.md) , [`help.termsOfService`](../../constructor/help.termsOfService/README.md) , [`help.userInfo`](../../constructor/help.userInfo/README.md) , [`inputBotInlineMessageMediaAuto`](../../constructor/inputBotInlineMessageMediaAuto/README.md) , [`inputBotInlineMessageMediaWebPage`](../../constructor/inputBotInlineMessageMediaWebPage/README.md) , [`inputBotInlineMessageText`](../../constructor/inputBotInlineMessageText/README.md) , [`inputBotInlineMessageWidget`](../../constructor/inputBotInlineMessageWidget/README.md) , [`inputBotInlineMessageWidgetId`](../../constructor/inputBotInlineMessageWidgetId/README.md) , [`inputBusinessChatLink`](../../constructor/inputBusinessChatLink/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputReplyToMessage`](../../constructor/inputReplyToMessage/README.md) , [`inputSingleMedia`](../../constructor/inputSingleMedia/README.md) , [`message`](../../constructor/message/README.md) , [`messageReplyHeader`](../../constructor/messageReplyHeader/README.md) , [`pollResults`](../../constructor/pollResults/README.md) , [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`textWithEntities`](../../constructor/textWithEntities/README.md) , [`updateServiceNotification`](../../constructor/updateServiceNotification/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Layer history

* [Layer 34](../../layer/34/README.md) : Added
