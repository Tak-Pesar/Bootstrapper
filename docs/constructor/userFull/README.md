[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / userFull

# userFull

Extended user info

```tl
userFull#b90c2afd flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true flags2:# sponsored_enabled:flags2.7?true can_view_revenue:flags2.9?true bot_can_manage_emoji_status:flags2.10?true display_gifts_button:flags2.16?true noforwards_my_enabled:flags2.23?true noforwards_peer_enabled:flags2.24?true unofficial_security_risk:flags2.26?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme:flags.15?ChatTheme private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights wallpaper:flags.24?WallPaper stories:flags.25?PeerStories business_work_hours:flags2.0?BusinessWorkHours business_location:flags2.1?BusinessLocation business_greeting_message:flags2.2?BusinessGreetingMessage business_away_message:flags2.3?BusinessAwayMessage business_intro:flags2.4?BusinessIntro birthday:flags2.5?Birthday personal_channel_id:flags2.6?long personal_channel_message:flags2.6?int stargifts_count:flags2.8?int starref_program:flags2.11?StarRefProgram bot_verification:flags2.12?BotVerification send_paid_messages_stars:flags2.14?long disallowed_gifts:flags2.15?DisallowedGiftsSettings stars_rating:flags2.17?StarsRating stars_my_pending_rating:flags2.18?StarsRating stars_my_pending_rating_date:flags2.18?int main_tab:flags2.20?ProfileTab saved_music:flags2.21?Document note:flags2.22?TextWithEntities bot_manager_id:flags2.25?long wallet_card:flags2.19?wallet.Card share_theme:flags2.27?ShareTheme = UserFull;
```

* ID : `#b90c2afd`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/userFull/](https://tl.liveproto.dev/constructor/userFull/)
* Telegram docs : [core.telegram.org/constructor/userFull](https://core.telegram.org/constructor/userFull)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `blocked` | `true` | Flag `flags.0` | Whether you have blocked this user |
| `phone_calls_available` | `true` | Flag `flags.4` | Whether this user can make VoIP calls |
| `phone_calls_private` | `true` | Flag `flags.5` | Whether this user's privacy settings allow you to call them |
| `can_pin_message` | `true` | Flag `flags.7` | Whether you can pin messages in the chat with this user, you can do this only for a chat with yourself |
| `has_scheduled` | `true` | Flag `flags.12` | Whether scheduled messages are available |
| `video_calls_available` | `true` | Flag `flags.13` | Whether the user can receive video calls |
| `voice_messages_forbidden` | `true` | Flag `flags.20` | Whether this user doesn't allow sending voice messages in a private chat with them |
| `translations_disabled` | `true` | Flag `flags.23` | Whether the real-time chat translation popup should be hidden |
| `stories_pinned_available` | `true` | Flag `flags.26` | Whether this user has some pinned stories |
| `blocked_my_stories_from` | `true` | Flag `flags.27` | Whether we've blocked this user, preventing them from seeing our stories |
| `wallpaper_overridden` | `true` | Flag `flags.28` | Whether the other user has chosen a custom wallpaper for us using [messages.setChatWallPaper](../../method/messages.setChatWallPaper/README.md) and the for\_both flag, see here for more info |
| `contact_require_premium` | `true` | Flag `flags.29` | If set, we cannot write to this user: subscribe to Telegram Premium to get permission to write to this user. To set this flag for ourselves invoke [account.setGlobalPrivacySettings](../../method/account.setGlobalPrivacySettings/README.md), setting the settings.new\_noncontact\_peers\_require\_premium flag, see here for more info |
| `read_dates_private` | `true` | Flag `flags.30` | If set, we cannot fetch the exact read date of messages we send to this user using [messages.getOutboxReadDate](../../method/messages.getOutboxReadDate/README.md). The exact read date of messages might still be unavailable for other reasons, see here for more info. To set this flag for ourselves invoke [account.setGlobalPrivacySettings](../../method/account.setGlobalPrivacySettings/README.md), setting the settings.hide\_read\_marks flag |
| `flags2` | `#` | Bit field | Flags, see TL conditional fields |
| `sponsored_enabled` | `true` | Flag `flags2.7` | Whether ads were re-enabled for the current account (only accessible to the currently logged-in user), see here for more info |
| `can_view_revenue` | `true` | Flag `flags2.9` | If set, this user can view ad revenue statistics for this bot |
| `bot_can_manage_emoji_status` | `true` | Flag `flags2.10` | If set, this is a bot that can change our emoji status |
| `display_gifts_button` | `true` | Flag `flags2.16` | If this flag is set for both us and another user (changed through [globalPrivacySettings](../../constructor/globalPrivacySettings/README.md)), a gift button should always be displayed in the text field in private chats with the other user: once clicked, the gift UI should be displayed, offering the user options to gift Telegram Premium subscriptions or Telegram Gifts |
| `noforwards_my_enabled` | `true` | Flag `flags2.23` | If set, content protection was enabled in this private chat by us |
| `noforwards_peer_enabled` | `true` | Flag `flags2.24` | If set, content protection was enabled in this private chat by this user |
| `unofficial_security_risk` | `true` | Flag `flags2.26` | If set, this user uses an unofficial Telegram client, and messages sent to them may be less secure; clients should display a warning in the user's profile |
| `id` | `long` | Required | User ID |
| `about` | `string` | Optional `flags.1` | Bio of the user |
| `settings` | [`PeerSettings`](../../type/PeerSettings/README.md) | Required | Peer settings |
| `personal_photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.21` | Personal profile photo, to be shown instead of profile\_photo |
| `profile_photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.2` | Profile photo |
| `fallback_photo` | [`Photo`](../../type/Photo/README.md) | Optional `flags.22` | Fallback profile photo, displayed if no photo is present in profile\_photo or personal\_photo, due to privacy settings |
| `notify_settings` | [`PeerNotifySettings`](../../type/PeerNotifySettings/README.md) | Required | Notification settings |
| `bot_info` | [`BotInfo`](../../type/BotInfo/README.md) | Optional `flags.3` | For bots, info about the bot (bot commands, etc) |
| `pinned_msg_id` | `int` | Optional `flags.6` | Message ID of the last pinned message |
| `common_chats_count` | `int` | Required | Chats in common with this user |
| `folder_id` | `int` | Optional `flags.11` | Peer folder ID, for more info click here |
| `ttl_period` | `int` | Optional `flags.14` | Time To Live of all messages in this chat; once a message is this many seconds old, it must be deleted |
| `theme` | [`ChatTheme`](../../type/ChatTheme/README.md) | Optional `flags.15` | The chat theme associated with this user |
| `private_forward_name` | `string` | Optional `flags.16` | Anonymized text to be shown instead of the user's name on forwarded messages |
| `bot_group_admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Optional `flags.17` | A suggested set of administrator rights for the bot, to be shown when adding the bot as admin to a group, see here for more info on how to handle them |
| `bot_broadcast_admin_rights` | [`ChatAdminRights`](../../type/ChatAdminRights/README.md) | Optional `flags.18` | A suggested set of administrator rights for the bot, to be shown when adding the bot as admin to a channel, see here for more info on how to handle them |
| `wallpaper` | [`WallPaper`](../../type/WallPaper/README.md) | Optional `flags.24` | Wallpaper to use in the private chat with the user |
| `stories` | [`PeerStories`](../../type/PeerStories/README.md) | Optional `flags.25` | Active stories |
| `business_work_hours` | [`BusinessWorkHours`](../../type/BusinessWorkHours/README.md) | Optional `flags2.0` | Telegram Business working hours |
| `business_location` | [`BusinessLocation`](../../type/BusinessLocation/README.md) | Optional `flags2.1` | Telegram Business location |
| `business_greeting_message` | [`BusinessGreetingMessage`](../../type/BusinessGreetingMessage/README.md) | Optional `flags2.2` | Telegram Business greeting message |
| `business_away_message` | [`BusinessAwayMessage`](../../type/BusinessAwayMessage/README.md) | Optional `flags2.3` | Telegram Business away message |
| `business_intro` | [`BusinessIntro`](../../type/BusinessIntro/README.md) | Optional `flags2.4` | Specifies a custom Telegram Business profile introduction |
| `birthday` | [`Birthday`](../../type/Birthday/README.md) | Optional `flags2.5` | Contains info about the user's birthday |
| `personal_channel_id` | `long` | Optional `flags2.6` | ID of the associated personal channel , that should be shown in the profile page |
| `personal_channel_message` | `int` | Optional `flags2.6` | ID of the latest message of the associated personal channel , that should be previewed in the profile page |
| `stargifts_count` | `int` | Optional `flags2.8` | Number of gifts the user has chosen to display on their profile |
| `starref_program` | [`StarRefProgram`](../../type/StarRefProgram/README.md) | Optional `flags2.11` | This bot has an active referral program |
| `bot_verification` | [`BotVerification`](../../type/BotVerification/README.md) | Optional `flags2.12` | Describes a bot verification icon |
| `send_paid_messages_stars` | `long` | Optional `flags2.14` | If set and bigger than 0, this user has enabled paid messages and we must pay the specified amount of Stars to send messages to them, see here for the full flow. If set and equal to 0, the user requires payment in general but we were exempted from paying for any of the reasons specified in the docs |
| `disallowed_gifts` | [`DisallowedGiftsSettings`](../../type/DisallowedGiftsSettings/README.md) | Optional `flags2.15` | Disallows the reception of specific gift types |
| `stars_rating` | [`StarsRating`](../../type/StarsRating/README.md) | Optional `flags2.17` | The user's star rating |
| `stars_my_pending_rating` | [`StarsRating`](../../type/StarsRating/README.md) | Optional `flags2.18` | Our pending star rating, only visible for ourselves |
| `stars_my_pending_rating_date` | `int` | Optional `flags2.18` | When the pending star rating will be applied, only visible for ourselves |
| `main_tab` | [`ProfileTab`](../../type/ProfileTab/README.md) | Optional `flags2.20` | The main tab for the user's profile, see here for more info |
| `saved_music` | [`Document`](../../type/Document/README.md) | Optional `flags2.21` | The first song on the music tab of the profile, see here for more info on the music profile tab |
| `note` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags2.22` | A private note for this contact, only visible to us; see here for more info on contact notes |
| `bot_manager_id` | `long` | Optional `flags2.25` | If this user is a managed bot , the ID of the user or manager bot that manages it |
| `wallet_card` | [`wallet.Card`](../../type/wallet.Card/README.md) | Optional `flags2.19` |  |
| `share_theme` | [`ShareTheme`](../../type/ShareTheme/README.md) | Optional `flags2.27` |  |

## Type

[`UserFull`](../../type/UserFull/README.md)

## Related

[`user`](../../constructor/user/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`communityFull`](../../constructor/communityFull/README.md) , [`inputUser`](../../constructor/inputUser/README.md) , [`notifyUsers`](../../constructor/notifyUsers/README.md) , [`peerUser`](../../constructor/peerUser/README.md) , [`updateUser`](../../constructor/updateUser/README.md)

## Layer history

* [Layer 235](../../layer/235/README.md) : Changed
* [Layer 232](../../layer/232/README.md) : Changed
* [Layer 224](../../layer/224/README.md) : Changed
* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 214](../../layer/214/README.md) : Changed
* [Layer 213](../../layer/213/README.md) : Changed
* [Layer 211](../../layer/211/README.md) : Changed
* [Layer 210](../../layer/210/README.md) : Changed
* [Layer 201](../../layer/201/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 195](../../layer/195/README.md) : Changed
* [Layer 193](../../layer/193/README.md) : Changed
* [Layer 192](../../layer/192/README.md) : Changed
* [Layer 189](../../layer/189/README.md) : Changed
* [Layer 178](../../layer/178/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Changed
* [Layer 172](../../layer/172/README.md) : Changed
* [Layer 167](../../layer/167/README.md) : Changed
* [Layer 164](../../layer/164/README.md) : Changed
* [Layer 161](../../layer/161/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 158](../../layer/158/README.md) : Changed
* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 151](../../layer/151/README.md) : Changed
* [Layer 144](../../layer/144/README.md) : Changed
* [Layer 140](../../layer/140/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 117](../../layer/117/README.md) : Changed
* [Layer 105](../../layer/105/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Changed
* [Layer 99](../../layer/99/README.md) : Changed
* [Layer 87](../../layer/87/README.md) : Changed
* [Layer 65](../../layer/65/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 59](../../layer/59/README.md) : Changed
* [Layer 58](../../layer/58/README.md) : Changed
* [Layer 49](../../layer/49/README.md) : Changed
* [Layer 31](../../layer/31/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
