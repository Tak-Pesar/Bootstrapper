[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageFwdHeader

# messageFwdHeader

Info about a forwarded message

```tl
messageFwdHeader#4e4df4bb flags:# imported:flags.7?true saved_out:flags.11?true from_id:flags.0?Peer from_name:flags.5?string date:int channel_post:flags.2?int post_author:flags.3?string saved_from_peer:flags.4?Peer saved_from_msg_id:flags.4?int saved_from_id:flags.8?Peer saved_from_name:flags.9?string saved_date:flags.10?int psa_type:flags.6?string = MessageFwdHeader;
```

* ID : `#4e4df4bb`
* Schema : API , Layer 233
* Added : [Layer 48](../../layer/48/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageFwdHeader/](https://tl.liveproto.dev/constructor/messageFwdHeader/)
* Telegram docs : [core.telegram.org/constructor/messageFwdHeader](https://core.telegram.org/constructor/messageFwdHeader)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `imported` | `true` | Flag `flags.7` | Whether this message was imported from a foreign chat service, click here for more info |
| `saved_out` | `true` | Flag `flags.11` | Only for messages forwarded to saved messages , set if the original message was outgoing (though the message may have been originally outgoing even if this flag is not set, if from\_id points to the current user) |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.0` | The ID of the user that originally sent the message |
| `from_name` | `string` | Optional `flags.5` | The name of the user that originally sent the message |
| `date` | `int` | Required | When was the message originally sent |
| `channel_post` | `int` | Optional `flags.2` | ID of the channel message that was forwarded |
| `post_author` | `string` | Optional `flags.3` | For channels and if signatures are enabled, author of the channel message |
| `saved_from_peer` | [`Peer`](../../type/Peer/README.md) | Optional `flags.4` | Only for messages forwarded to saved messages , contains the dialog where the message was originally sent |
| `saved_from_msg_id` | `int` | Optional `flags.4` | Only for messages forwarded to saved messages , contains the original ID of the message in saved\_from\_peer |
| `saved_from_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.8` | Only for forwarded messages reforwarded to saved messages , contains the sender of the original message (i.e. if user A sends a message, then user B forwards it somewhere, then user C saves it to saved messages, this field will contain the ID of user B and from\_id will contain the ID of user A) |
| `saved_from_name` | `string` | Optional `flags.9` | Only for forwarded messages from users with forward privacy enabled, sent by users with forward privacy enabled, reforwarded to saved messages , contains the sender of the original message (i.e. if user A (fwd privacy enabled) sends a message, then user B (fwd privacy enabled) forwards it somewhere, then user C saves it to saved messages, this field will contain the name of user B and from\_name will contain the name of user A) |
| `saved_date` | `int` | Optional `flags.10` | Only for forwarded messages reforwarded to saved messages , indicates when was the original message sent (i.e. if user A sends a message @ unixtime 1, then user B forwards it somewhere @ unixtime 2, then user C saves it to saved messages @ unixtime 3, this field will contain 2, date will contain 1 and the date of the containing message will contain 3) |
| `psa_type` | `string` | Optional `flags.6` | PSA type |

## Type

[`MessageFwdHeader`](../../type/MessageFwdHeader/README.md)

## Related

[`messageReplyHeader`](../../constructor/messageReplyHeader/README.md) , [`storyFwdHeader`](../../constructor/storyFwdHeader/README.md) , [`messageReplyStoryHeader`](../../constructor/messageReplyStoryHeader/README.md) , [`message`](../../constructor/message/README.md) , [`draftMessage`](../../constructor/draftMessage/README.md) , [`encryptedMessage`](../../constructor/encryptedMessage/README.md) , [`ephemeralMessage`](../../constructor/ephemeralMessage/README.md) , [`messageEmpty`](../../constructor/messageEmpty/README.md)

## Layer history

* [Layer 170](../../layer/170/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 119](../../layer/119/README.md) : Changed
* [Layer 113](../../layer/113/README.md) : Changed
* [Layer 97](../../layer/97/README.md) : Changed
* [Layer 73](../../layer/73/README.md) : Changed
* [Layer 70](../../layer/70/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Added
