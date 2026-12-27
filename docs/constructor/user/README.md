[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / user

# user

Indicates info about a certain user

```tl
user#b1b8cc83 flags:# self:flags.10?true contact:flags.11?true mutual_contact:flags.12?true deleted:flags.13?true bot:flags.14?true bot_chat_history:flags.15?true bot_nochats:flags.16?true verified:flags.17?true restricted:flags.18?true min:flags.20?true bot_inline_geo:flags.21?true support:flags.23?true scam:flags.24?true apply_min_photo:flags.25?true fake:flags.26?true bot_attach_menu:flags.27?true premium:flags.28?true attach_menu_enabled:flags.29?true flags2:# bot_can_edit:flags2.1?true close_friend:flags2.2?true stories_hidden:flags2.3?true stories_unavailable:flags2.4?true contact_require_premium:flags2.10?true bot_business:flags2.11?true bot_has_main_app:flags2.13?true bot_forum_view:flags2.16?true bot_forum_can_manage_topics:flags2.17?true bot_can_manage_bots:flags2.18?true bot_guestchat:flags2.19?true bot_guard:flags2.20?true bot_forum_sidebar:flags2.22?true id:long access_hash:flags.0?long first_name:flags.1?string last_name:flags.2?string username:flags.3?string phone:flags.4?string photo:flags.5?UserProfilePhoto status:flags.6?UserStatus bot_info_version:flags.14?int restriction_reason:flags.18?Vector<RestrictionReason> bot_inline_placeholder:flags.19?string lang_code:flags.22?string emoji_status:flags.30?EmojiStatus usernames:flags2.0?Vector<Username> stories_max_id:flags2.5?RecentStory color:flags2.8?PeerColor profile_color:flags2.9?PeerColor bot_active_users:flags2.12?int bot_verification_icon:flags2.14?long send_paid_messages_stars:flags2.15?long linked_community_id:flags2.21?long = User;
```

* ID : `#b1b8cc83`
* Schema : API , Layer 233
* Added : [Layer 31](../../layer/31/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/user/](https://tl.liveproto.dev/constructor/user/)
* Telegram docs : [core.telegram.org/constructor/user](https://core.telegram.org/constructor/user)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `self` | `true` | Flag `flags.10` | Whether this user indicates the currently logged in user |
| `contact` | `true` | Flag `flags.11` | Whether this user is a contact When updating the local peer database, do not apply changes to this field if the min flag is set |
| `mutual_contact` | `true` | Flag `flags.12` | Whether this user is a mutual contact. When updating the local peer database, do not apply changes to this field if the min flag is set |
| `deleted` | `true` | Flag `flags.13` | Whether the account of this user was deleted. Changes to this flag should invalidate the local [userFull](../../constructor/userFull/README.md) cache for this user ID, see here for more info |
| `bot` | `true` | Flag `flags.14` | Is this user a bot? Changes to this flag should invalidate the local [userFull](../../constructor/userFull/README.md) cache for this user ID, see here for more info |
| `bot_chat_history` | `true` | Flag `flags.15` | Can the bot see all messages in groups? |
| `bot_nochats` | `true` | Flag `flags.16` | Can the bot be added to groups? |
| `verified` | `true` | Flag `flags.17` | Whether this user is verified |
| `restricted` | `true` | Flag `flags.18` | Access to this user must be restricted for the reason specified in restriction\_reason |
| `min` | `true` | Flag `flags.20` | See min |
| `bot_inline_geo` | `true` | Flag `flags.21` | Whether the bot can request our geolocation in inline mode |
| `support` | `true` | Flag `flags.23` | Whether this is an official support user |
| `scam` | `true` | Flag `flags.24` | This may be a scam user |
| `apply_min_photo` | `true` | Flag `flags.25` | If set and min is set, the value of photo can be used to update the local database, see the documentation of that flag for more info |
| `fake` | `true` | Flag `flags.26` | If set, this user was reported by many users as a fake or scam user: be careful when interacting with them |
| `bot_attach_menu` | `true` | Flag `flags.27` | Whether this bot offers an attachment menu web app |
| `premium` | `true` | Flag `flags.28` | Whether this user is a Telegram Premium user Changes to this flag should invalidate the local [userFull](../../constructor/userFull/README.md) cache for this user ID, see here for more info. Changes to this flag if the self flag is set should also trigger the following calls, to refresh the respective caches: - The [help.getConfig](../../method/help.getConfig/README.md) cache - The [messages.getTopReactions](../../method/messages.getTopReactions/README.md) cache if the bot flag is not set |
| `attach_menu_enabled` | `true` | Flag `flags.29` | Whether we installed the attachment menu web app offered by this bot. When updating the local peer database, do not apply changes to this field if the min flag is set |
| `flags2` | `#` | Bit field | Flags, see TL conditional fields |
| `bot_can_edit` | `true` | Flag `flags2.1` | Whether we can edit the profile picture, name, about text and description of this bot because we own it. When updating the local peer database, do not apply changes to this field if the min flag is set. Changes to this flag (if min is not set) should invalidate the local [userFull](../../constructor/userFull/README.md) cache for this user ID |
| `close_friend` | `true` | Flag `flags2.2` | Whether we marked this user as a close friend, see here for more info. When updating the local peer database, do not apply changes to this field if the min flag is set |
| `stories_hidden` | `true` | Flag `flags2.3` | Whether we have hidden all active stories of this user. When updating the local peer database, do not apply changes to this field if the min flag is set |
| `stories_unavailable` | `true` | Flag `flags2.4` | No stories from this user are visible |
| `contact_require_premium` | `true` | Flag `flags2.10` | See here for more info on this flag |
| `bot_business` | `true` | Flag `flags2.11` | Whether this bot can be connected to a user as specified here |
| `bot_has_main_app` | `true` | Flag `flags2.13` | If set, this bot has configured a Main Mini App |
| `bot_forum_view` | `true` | Flag `flags2.16` | If set, this bot supports bot forum topics |
| `bot_forum_can_manage_topics` | `true` | Flag `flags2.17` | If set, this bot supports bot forum topics , and users (not just the bot!) are allowed to create and manage bot forum topics in their private chat with the bot |
| `bot_can_manage_bots` | `true` | Flag `flags2.18` | If set, this bot is a manager bot that can create and manage managed bots on behalf of the user |
| `bot_guestchat` | `true` | Flag `flags2.19` | If set, this bot can be invoked as a guest in chats |
| `bot_guard` | `true` | Flag `flags2.20` |  |
| `bot_forum_sidebar` | `true` | Flag `flags2.22` |  |
| `id` | `long` | Required | ID of the user, see here for more info and the available ID range |
| `access_hash` | `long` | Optional `flags.0` | Access hash of the user, see here for more info. If this flag is set, when updating the local peer database, generate a virtual flag called min\_access\_hash, which is: - Set to true if min is set AND -- The phone flag is not set OR -- The phone flag is set and the associated phone number string is non-empty - Set to false otherwise. Then, apply both access\_hash and min\_access\_hash to the local database if: - min\_access\_hash is false OR - min\_access\_hash is true AND -- There is no locally cached object for this user OR -- There is no access\_hash in the local cache OR -- The cached object's min\_access\_hash is also true If the final merged object stored to the database has the min\_access\_hash field set to true, the related access\_hash is only suitable to use in [inputPeerPhotoFileLocation](../../constructor/inputPeerPhotoFileLocation/README.md) , to directly download the profile pictures of users, everywhere else a inputPeer\*FromMessage constructor will have to be generated as specified here . Bots can also use min access hashes in some conditions, by passing 0 instead of the min access hash |
| `first_name` | `string` | Optional `flags.1` | First name. When updating the local peer database, apply changes to this field only if: - The min flag is not set OR - The min flag is set AND -- The min flag of the locally cached user entry is set |
| `last_name` | `string` | Optional `flags.2` | Last name. When updating the local peer database, apply changes to this field only if: - The min flag is not set OR - The min flag is set AND -- The min flag of the locally cached user entry is set |
| `username` | `string` | Optional `flags.3` | Main active username. When updating the local peer database, apply changes to this field only if: - The min flag is not set OR - The min flag is set AND -- The min flag of the locally cached user entry is set. Changes to this flag should invalidate the local [userFull](../../constructor/userFull/README.md) cache for this user ID if the above conditions are respected and the bot\_can\_edit flag is also set |
| `phone` | `string` | Optional `flags.4` | Phone number. When updating the local peer database, apply changes to this field only if: - The min flag is not set OR - The min flag is set AND -- The min flag of the locally cached user entry is set |
| `photo` | [`UserProfilePhoto`](../../type/UserProfilePhoto/README.md) | Optional `flags.5` | Profile picture of user. When updating the local peer database, apply changes to this field only if: - The min flag is not set OR - The min flag is set AND -- The apply\_min\_photo flag is set OR -- The min flag of the locally cached user entry is set |
| `status` | [`UserStatus`](../../type/UserStatus/README.md) | Optional `flags.6` | Online status of user. When updating the local peer database, apply changes to this field only if: - The min flag is not set OR - The min flag is set AND -- The min flag of the locally cached user entry is set OR -- The locally cached user entry is equal to [userStatusEmpty](../../constructor/userStatusEmpty/README.md) |
| `bot_info_version` | `int` | Optional `flags.14` | Version of the bot\_info field in [userFull](../../constructor/userFull/README.md), incremented every time it changes. Changes to this flag should invalidate the local [userFull](../../constructor/userFull/README.md) cache for this user ID, see here for more info |
| `restriction_reason` | `Vector<`[`RestrictionReason`](../../type/RestrictionReason/README.md)`>` | Optional `flags.18` | Contains the reason why access to this user must be restricted |
| `bot_inline_placeholder` | `string` | Optional `flags.19` | Inline placeholder for this inline bot |
| `lang_code` | `string` | Optional `flags.22` | Language code of the user |
| `emoji_status` | [`EmojiStatus`](../../type/EmojiStatus/README.md) | Optional `flags.30` | Emoji status |
| `usernames` | `Vector<`[`Username`](../../type/Username/README.md)`>` | Optional `flags2.0` | Additional usernames. When updating the local peer database, apply changes to this field only if: - The min flag is not set OR - The min flag is set AND -- The min flag of the locally cached user entry is set. Changes to this flag (if the above conditions are respected) should invalidate the local [userFull](../../constructor/userFull/README.md) cache for this user ID |
| `stories_max_id` | [`RecentStory`](../../type/RecentStory/README.md) | Optional `flags2.5` | Summary of the user's active stories . When updating the local peer database, do not apply changes to this field if the min flag of the incoming constructor is set |
| `color` | [`PeerColor`](../../type/PeerColor/README.md) | Optional `flags2.8` | The user's accent color |
| `profile_color` | [`PeerColor`](../../type/PeerColor/README.md) | Optional `flags2.9` | The user's profile color |
| `bot_active_users` | `int` | Optional `flags2.12` | Monthly Active Users (MAU) of this bot (may be absent for small bots) |
| `bot_verification_icon` | `long` | Optional `flags2.14` | Describes a bot verification icon |
| `send_paid_messages_stars` | `long` | Optional `flags2.15` | If set, the user has enabled paid messages , we might need to pay the specified amount of Stars to send them messages, depending on the configured exceptions: check [userFull](../../constructor/userFull/README.md).send\_paid\_messages\_stars or [users.getRequirementsToContact](../../method/users.getRequirementsToContact/README.md) to see if the currently logged in user actually has to pay or not, see here for the full flow |
| `linked_community_id` | `long` | Optional `flags2.21` |  |

## Type

[`User`](../../type/User/README.md)

Other constructors of this type : [`userEmpty`](../../constructor/userEmpty/README.md)

## Related

[`inputUser`](../../constructor/inputUser/README.md) , [`notifyUsers`](../../constructor/notifyUsers/README.md) , [`peerUser`](../../constructor/peerUser/README.md) , [`updateUser`](../../constructor/updateUser/README.md) , [`userEmpty`](../../constructor/userEmpty/README.md) , [`userFull`](../../constructor/userFull/README.md) , [`userWallet`](../../constructor/userWallet/README.md) , [`inputNotifyUsers`](../../constructor/inputNotifyUsers/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Changed
* [Layer 228](../../layer/228/README.md) : Changed
* [Layer 226](../../layer/226/README.md) : Changed
* [Layer 225](../../layer/225/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 185](../../layer/185/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 172](../../layer/172/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 158](../../layer/158/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 143](../../layer/143/README.md) : Changed
* [Layer 142](../../layer/142/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Changed
* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 117](../../layer/117/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 95](../../layer/95/README.md) : Changed
* [Layer 66](../../layer/66/README.md) : Changed
* [Layer 51](../../layer/51/README.md) : Changed
* [Layer 48](../../layer/48/README.md) : Changed
* [Layer 45](../../layer/45/README.md) : Changed
* [Layer 44](../../layer/44/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Added
