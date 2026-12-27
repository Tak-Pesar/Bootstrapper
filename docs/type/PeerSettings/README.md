[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PeerSettings

# PeerSettings

List of actions that are possible when interacting with this user, to be shown as suggested actions in the chat bar

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PeerSettings/](https://tl.liveproto.dev/type/PeerSettings/)
* Telegram docs : [core.telegram.org/type/PeerSettings](https://core.telegram.org/type/PeerSettings)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`peerSettings`](../../constructor/peerSettings/README.md) | `#f47741f7` | List of actions that are possible when interacting with this user, to be shown as suggested actions in the chat action bar , see here for more info |

## Signature

```tl
peerSettings#f47741f7 flags:# report_spam:flags.0?true add_contact:flags.1?true block_contact:flags.2?true share_contact:flags.3?true need_contacts_exception:flags.4?true report_geo:flags.5?true autoarchived:flags.7?true invite_members:flags.8?true request_chat_broadcast:flags.10?true business_bot_paused:flags.11?true business_bot_can_reply:flags.12?true geo_distance:flags.6?int request_chat_title:flags.9?string request_chat_date:flags.9?int business_bot_id:flags.13?long business_bot_manage_url:flags.13?string charge_paid_message_stars:flags.14?long registration_month:flags.15?string phone_country:flags.16?string name_change_date:flags.17?int photo_change_date:flags.18?int = PeerSettings;
```

## Used by

### Contained in 3

[`messages.peerSettings`](../../constructor/messages.peerSettings/README.md) , [`updatePeerSettings`](../../constructor/updatePeerSettings/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 49](../../layer/49/README.md) : Added
* [Layer 1](../../layer/1/README.md) : Added
