[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / globalPrivacySettings

# globalPrivacySettings

Global privacy settings

```tl
globalPrivacySettings#fe41b34f flags:# archive_and_mute_new_noncontact_peers:flags.0?true keep_archived_unmuted:flags.1?true keep_archived_folders:flags.2?true hide_read_marks:flags.3?true new_noncontact_peers_require_premium:flags.4?true display_gifts_button:flags.7?true noncontact_peers_paid_stars:flags.5?long disallowed_gifts:flags.6?DisallowedGiftsSettings = GlobalPrivacySettings;
```

* ID : `#fe41b34f`
* Schema : API , Layer 233
* Added : [Layer 116](../../layer/116/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/globalPrivacySettings/](https://tl.liveproto.dev/constructor/globalPrivacySettings/)
* Telegram docs : [core.telegram.org/constructor/globalPrivacySettings](https://core.telegram.org/constructor/globalPrivacySettings)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `archive_and_mute_new_noncontact_peers` | `true` | Flag `flags.0` | Whether to archive and mute new chats from non-contacts |
| `keep_archived_unmuted` | `true` | Flag `flags.1` | Whether unmuted chats will be kept in the Archive chat list when they get a new message |
| `keep_archived_folders` | `true` | Flag `flags.2` | Whether unmuted chats that are always included or pinned in a folder, will be kept in the Archive chat list when they get a new message. Ignored if keep\_archived\_unmuted is set |
| `hide_read_marks` | `true` | Flag `flags.3` | If this flag is set, the [inputPrivacyKeyStatusTimestamp](../../constructor/inputPrivacyKeyStatusTimestamp/README.md) key will also apply to the ability to use [messages.getOutboxReadDate](../../method/messages.getOutboxReadDate/README.md) on messages sent to us. Meaning, users that cannot see our exact last online date due to the current value of the [inputPrivacyKeyStatusTimestamp](../../constructor/inputPrivacyKeyStatusTimestamp/README.md) key will receive a 403 USER\_PRIVACY\_RESTRICTED error when invoking [messages.getOutboxReadDate](../../method/messages.getOutboxReadDate/README.md) to fetch the exact read date of a message they sent to us. The [userFull](../../constructor/userFull/README.md).read\_dates\_private flag will be set for users that have this flag enabled |
| `new_noncontact_peers_require_premium` | `true` | Flag `flags.4` | See here for more info on this flag |
| `display_gifts_button` | `true` | Flag `flags.7` | Enables or disables our [userFull](../../constructor/userFull/README.md).display\_gifts\_button flag: if the [userFull](../../constructor/userFull/README.md).display\_gifts\_button flag of both us and another user is set, a gift button should always be displayed in the text field in private chats with the other user: once clicked, the gift UI should be displayed, offering the user options to gift Telegram Premium subscriptions or Telegram Gifts |
| `noncontact_peers_paid_stars` | `long` | Optional `flags.5` | If configured, specifies the number of stars users must pay us to send us a message, see here for more info on paid messages |
| `disallowed_gifts` | [`DisallowedGiftsSettings`](../../type/DisallowedGiftsSettings/README.md) | Optional `flags.6` | Disallows the reception of specific gift types |

## Type

[`GlobalPrivacySettings`](../../type/GlobalPrivacySettings/README.md)

## Related

[`codeSettings`](../../constructor/codeSettings/README.md) , [`peerSettings`](../../constructor/peerSettings/README.md) , [`themeSettings`](../../constructor/themeSettings/README.md) , [`updatePrivacy`](../../constructor/updatePrivacy/README.md) , [`autoDownloadSettings`](../../constructor/autoDownloadSettings/README.md) , [`autoSaveSettings`](../../constructor/autoSaveSettings/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md) , [`botVerifierSettings`](../../constructor/botVerifierSettings/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 172](../../layer/172/README.md) : Changed
* [Layer 160](../../layer/160/README.md) : Changed
* [Layer 116](../../layer/116/README.md) : Added
