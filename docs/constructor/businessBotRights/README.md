[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / businessBotRights

# businessBotRights

Business bot rights

```tl
businessBotRights#a0624cf7 flags:# reply:flags.0?true read_messages:flags.1?true delete_sent_messages:flags.2?true delete_received_messages:flags.3?true edit_name:flags.4?true edit_bio:flags.5?true edit_profile_photo:flags.6?true edit_username:flags.7?true view_gifts:flags.8?true sell_gifts:flags.9?true change_gift_settings:flags.10?true transfer_and_upgrade_gifts:flags.11?true transfer_stars:flags.12?true manage_stories:flags.13?true = BusinessBotRights;
```

* ID : `#a0624cf7`
* Schema : API , Layer 233
* Added : [Layer 201](../../layer/201/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/businessBotRights/](https://tl.liveproto.dev/constructor/businessBotRights/)
* Telegram docs : [core.telegram.org/constructor/businessBotRights](https://core.telegram.org/constructor/businessBotRights)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `reply` | `true` | Flag `flags.0` | Whether the bot can send and edit messages in private chats that had incoming messages in the last 24 hours |
| `read_messages` | `true` | Flag `flags.1` | Whether the bot can mark incoming private messages as read |
| `delete_sent_messages` | `true` | Flag `flags.2` | Whether the bot can delete messages sent by the bot |
| `delete_received_messages` | `true` | Flag `flags.3` | Whether the bot can delete received private messages in managed chats |
| `edit_name` | `true` | Flag `flags.4` | Whether the bot can edit the first and last name of the business account |
| `edit_bio` | `true` | Flag `flags.5` | Whether the bot can edit the bio of the business account |
| `edit_profile_photo` | `true` | Flag `flags.6` | Whether the bot can edit the profile photo of the business account |
| `edit_username` | `true` | Flag `flags.7` | Whether the bot can edit the username of the business account |
| `view_gifts` | `true` | Flag `flags.8` | Whether the bot can view gifts and the amount of Telegram Stars owned by the business account |
| `sell_gifts` | `true` | Flag `flags.9` | Whether the bot can convert regular gifts owned by the business account to Telegram Stars |
| `change_gift_settings` | `true` | Flag `flags.10` | Whether the bot can change the privacy settings pertaining to gifts for the business account |
| `transfer_and_upgrade_gifts` | `true` | Flag `flags.11` | Whether the bot can transfer and upgrade gifts owned by the business account |
| `transfer_stars` | `true` | Flag `flags.12` | Whether the bot can transfer Telegram Stars received by the business account to its own account, or use them to upgrade and transfer gifts |
| `manage_stories` | `true` | Flag `flags.13` | Whether the bot can post, edit and delete stories on behalf of the business account |

## Type

[`BusinessBotRights`](../../type/BusinessBotRights/README.md)

## Related

[`botBusinessConnection`](../../constructor/botBusinessConnection/README.md) , [`businessBotRecipients`](../../constructor/businessBotRecipients/README.md) , [`inputBusinessBotRecipients`](../../constructor/inputBusinessBotRecipients/README.md) , [`updateBotBusinessConnect`](../../constructor/updateBotBusinessConnect/README.md) , [`updateBotDeleteBusinessMessage`](../../constructor/updateBotDeleteBusinessMessage/README.md) , [`updateBotEditBusinessMessage`](../../constructor/updateBotEditBusinessMessage/README.md) , [`updateBotNewBusinessMessage`](../../constructor/updateBotNewBusinessMessage/README.md) , [`updateBusinessBotCallbackQuery`](../../constructor/updateBusinessBotCallbackQuery/README.md)

## Layer history

* [Layer 201](../../layer/201/README.md) : Added
