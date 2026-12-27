[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / peerSettings

# peerSettings

List of actions that are possible when interacting with this user, to be shown as suggested actions in the chat action bar , see here for more info

```tl
peerSettings#f47741f7 flags:# report_spam:flags.0?true add_contact:flags.1?true block_contact:flags.2?true share_contact:flags.3?true need_contacts_exception:flags.4?true report_geo:flags.5?true autoarchived:flags.7?true invite_members:flags.8?true request_chat_broadcast:flags.10?true business_bot_paused:flags.11?true business_bot_can_reply:flags.12?true geo_distance:flags.6?int request_chat_title:flags.9?string request_chat_date:flags.9?int business_bot_id:flags.13?long business_bot_manage_url:flags.13?string charge_paid_message_stars:flags.14?long registration_month:flags.15?string phone_country:flags.16?string name_change_date:flags.17?int photo_change_date:flags.18?int = PeerSettings;
```

* ID : `#f47741f7`
* Schema : API , Layer 233
* Added : [Layer 49](../../layer/49/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/peerSettings/](https://tl.liveproto.dev/constructor/peerSettings/)
* Telegram docs : [core.telegram.org/constructor/peerSettings](https://core.telegram.org/constructor/peerSettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `report_spam` | `true` | Flag `flags.0` | Whether we can still report the user for spam |
| `add_contact` | `true` | Flag `flags.1` | Whether we can add the user as contact |
| `block_contact` | `true` | Flag `flags.2` | Whether we can block the user |
| `share_contact` | `true` | Flag `flags.3` | Whether we can share the user's contact |
| `need_contacts_exception` | `true` | Flag `flags.4` | Whether a special exception for contacts is needed |
| `report_geo` | `true` | Flag `flags.5` | Whether we can report a geogroup as irrelevant for this location |
| `autoarchived` | `true` | Flag `flags.7` | Whether this peer was automatically archived according to privacy settings and can be unarchived |
| `invite_members` | `true` | Flag `flags.8` | If set, this is a recently created group chat to which new members can be invited |
| `request_chat_broadcast` | `true` | Flag `flags.10` | This flag is set if request\_chat\_title and request\_chat\_date fields are set and the join request is related to a channel (otherwise if only the request fields are set, the join request is related to a chat) |
| `business_bot_paused` | `true` | Flag `flags.11` | This flag is set if both business\_bot\_id and business\_bot\_manage\_url are set and all connected business bots were paused in this chat using [account.toggleConnectedBotPaused](../../method/account.toggleConnectedBotPaused/README.md) |
| `business_bot_can_reply` | `true` | Flag `flags.12` | This flag is set if both business\_bot\_id and business\_bot\_manage\_url are set and connected business bots can reply to messages in this chat, as specified by the settings during initial configuration |
| `geo_distance` | `int` | Optional `flags.6` | Distance in meters between us and this peer |
| `request_chat_title` | `string` | Optional `flags.9` | If set, this is a private chat with an administrator of a chat or channel to which the user sent a join request, and this field contains the chat/channel's title |
| `request_chat_date` | `int` | Optional `flags.9` | If set, this is a private chat with an administrator of a chat or channel to which the user sent a join request, and this field contains the timestamp when the join request was sent |
| `business_bot_id` | `long` | Optional `flags.13` | Contains the ID of the business bot managing this chat, used to display info about the bot in the action bar |
| `business_bot_manage_url` | `string` | Optional `flags.13` | Contains a deep link , used to open a management menu in the business bot. This flag is set if and only if business\_bot\_id is set |
| `charge_paid_message_stars` | `long` | Optional `flags.14` | All users that must pay us to send us private messages will have this flag set only for us, containing the amount of required stars, see here for more info on paid messages |
| `registration_month` | `string` | Optional `flags.15` | Used to display the user's registration year and month, the string is in MM.YYYY format, where MM is the registration month (1-12), and YYYY is the registration year |
| `phone_country` | `string` | Optional `flags.16` | The country code of the user's phone number |
| `name_change_date` | `int` | Optional `flags.17` | When was the user's name last changed |
| `photo_change_date` | `int` | Optional `flags.18` | When was the user's photo last changed |

## Type

[`PeerSettings`](../../type/PeerSettings/README.md)

## Related

[`peerNotifySettings`](../../constructor/peerNotifySettings/README.md) , [`updatePeerSettings`](../../constructor/updatePeerSettings/README.md) , [`inputPeerNotifySettings`](../../constructor/inputPeerNotifySettings/README.md) , [`codeSettings`](../../constructor/codeSettings/README.md) , [`communityPeer`](../../constructor/communityPeer/README.md) , [`dialogPeer`](../../constructor/dialogPeer/README.md) , [`folderPeer`](../../constructor/folderPeer/README.md) , [`notifyPeer`](../../constructor/notifyPeer/README.md)

## Layer history

* [Layer 235](../../layer/235/README.md) : Changed
* [Layer 234](../../layer/234/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Changed
* [Layer 49](../../layer/49/README.md) : Added
* [Layer 1](../../layer/1/README.md) : Added
