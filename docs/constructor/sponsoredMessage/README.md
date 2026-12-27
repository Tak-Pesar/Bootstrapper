[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / sponsoredMessage

# sponsoredMessage

A sponsored message

```tl
sponsoredMessage#7dbf8673 flags:# recommended:flags.5?true can_report:flags.12?true random_id:bytes url:string title:string message:string entities:flags.1?Vector<MessageEntity> photo:flags.6?Photo media:flags.14?MessageMedia color:flags.13?PeerColor button_text:string sponsor_info:flags.7?string additional_info:flags.8?string min_display_duration:flags.15?int max_display_duration:flags.15?int = SponsoredMessage;
```

* ID : `#7dbf8673`
* Schema : API , Layer 233
* Added : [Layer 132](../../layer/132/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/sponsoredMessage/](https://tl.liveproto.dev/constructor/sponsoredMessage/)
* Telegram docs : [core.telegram.org/constructor/sponsoredMessage](https://core.telegram.org/constructor/sponsoredMessage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `recommended` | `true` | Flag `flags.5` | Whether the message needs to be labeled as "recommended" instead of "sponsored" |
| `can_report` | `true` | Flag `flags.12` | Whether this message can be reported as specified here |
| `random_id` | `bytes` | Required | Message ID. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `url` | `string` | Required | Contains the URL to open when the user clicks on the sponsored message |
| `title` | `string` | Required | Contains the title of the sponsored message |
| `message` | `string` | Required | Sponsored message |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text in message |
| `photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.6` | If set, contains a custom profile photo bubble that should be displayed for the sponsored message, like for messages sent in groups |
| `media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Optional `flags.14` | If set, contains some media |
| `color` | [`PeerColor`](../../type/PeerColor/README.md) | Optional `flags.13` | If set, the sponsored message should use the message accent color specified in color |
| `button_text` | `string` | Required | Label of the sponsored message button |
| `sponsor_info` | `string` | Optional `flags.7` | If set, contains additional information about the sponsor to be shown along with the message |
| `additional_info` | `string` | Optional `flags.8` | If set, contains additional information about the sponsored message to be shown along with the message |
| `min_display_duration` | `int` | Optional `flags.15` | For sponsored messages to show on channel videos , allow the user to hide the ad only after the specified amount of seconds |
| `max_display_duration` | `int` | Optional `flags.15` | For sponsored messages to show on channel videos , autohide the ad after after the specified amount of seconds |

## Type

[`SponsoredMessage`](../../type/SponsoredMessage/README.md)

## Related

[`sponsoredMessageReportOption`](../../constructor/sponsoredMessageReportOption/README.md) , [`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md) , [`messageRange`](../../constructor/messageRange/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md)

## Layer history

* [Layer 205](../../layer/205/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 178](../../layer/178/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 159](../../layer/159/README.md) : Changed
* [Layer 154](../../layer/154/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Changed
* [Layer 134](../../layer/134/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Added
