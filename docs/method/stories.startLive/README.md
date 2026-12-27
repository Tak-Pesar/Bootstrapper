[Overview](../../README.md) / [Methods](../../methods.md) / [stories](../../methods.md#stories) / startLive

# stories.startLive

Start a live story, optionally using RTMP livestream mode, see here for the full flow

```tl
stories.startLive#d069ccde flags:# pinned:flags.2?true noforwards:flags.4?true rtmp_stream:flags.5?true peer:InputPeer caption:flags.0?string entities:flags.1?Vector<MessageEntity> privacy_rules:Vector<InputPrivacyRule> random_id:long messages_enabled:flags.6?Bool send_paid_messages_stars:flags.7?long = Updates;
```

* ID : `#d069ccde`
* Schema : API , Layer 233
* Added : [Layer 217](../../layer/217/README.md)
* LiveProto TL : [tl.liveproto.dev/method/stories.startLive/](https://tl.liveproto.dev/method/stories.startLive/)
* Telegram docs : [core.telegram.org/method/stories.startLive](https://core.telegram.org/method/stories.startLive)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `pinned` | `true` | Flag `flags.2` | Whether to pin the live story on the peer's profile |
| `noforwards` | `true` | Flag `flags.4` | Whether viewers must be prevented from forwarding or saving the live story |
| `rtmp_stream` | `true` | Flag `flags.5` | Create the live story in RTMP livestream mode , where one external streamer publishes all audio and video |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | User, supergroup or channel that will own the live story; basic groups cannot post live stories |
| `caption` | `string` | Optional `flags.0` | Live story caption |
| `entities` | `Vector<`[`MessageEntity`](../../type/MessageEntity/README.md)`>` | Optional `flags.1` | Message entities for styled text |
| `privacy_rules` | `Vector<`[`InputPrivacyRule`](../../type/InputPrivacyRule/README.md)`>` | Required | Privacy rules defining who can view the live story |
| `random_id` | `long` | Required | Client-generated random ID used to prevent duplicate live stories. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `messages_enabled` | [`Bool`](../../type/Bool/README.md) | Optional `flags.6` | Whether the in-call message overlay should be enabled |
| `send_paid_messages_stars` | `long` | Optional `flags.7` | Minimum Telegram Stars donation required from users other than the live story owner for each comment; the owner may always comment without donating, and 0 allows free comments for everyone |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_MONOFORUM_UNSUPPORTED` | Monoforums do not support this feature |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `STORY_LIVE_ALREADY_%d` | This peer already has an active live story, and its ID is equal to %d |

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
