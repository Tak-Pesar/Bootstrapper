[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / dialogFilter

# dialogFilter

Dialog filter AKA folder

```tl
dialogFilter#aa472651 flags:# contacts:flags.0?true non_contacts:flags.1?true groups:flags.2?true broadcasts:flags.3?true bots:flags.4?true exclude_muted:flags.11?true exclude_read:flags.12?true exclude_archived:flags.13?true title_noanimate:flags.28?true id:int title:TextWithEntities emoticon:flags.25?string color:flags.27?int pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> exclude_peers:Vector<InputPeer> = DialogFilter;
```

* ID : `#aa472651`
* Schema : API , Layer 233
* Added : [Layer 111](../../layer/111/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/dialogFilter/](https://tl.liveproto.dev/constructor/dialogFilter/)
* Telegram docs : [core.telegram.org/constructor/dialogFilter](https://core.telegram.org/constructor/dialogFilter)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `contacts` | `true` | Flag `flags.0` | Whether to include all contacts in this folder |
| `non_contacts` | `true` | Flag `flags.1` | Whether to include all non-contacts in this folder |
| `groups` | `true` | Flag `flags.2` | Whether to include all groups in this folder |
| `broadcasts` | `true` | Flag `flags.3` | Whether to include all channels in this folder |
| `bots` | `true` | Flag `flags.4` | Whether to include all bots in this folder |
| `exclude_muted` | `true` | Flag `flags.11` | Whether to exclude muted chats from this folder |
| `exclude_read` | `true` | Flag `flags.12` | Whether to exclude read chats from this folder |
| `exclude_archived` | `true` | Flag `flags.13` | Whether to exclude archived chats from this folder |
| `title_noanimate` | `true` | Flag `flags.28` | If set, any animated emojis present in title should not be animated and should be instead frozen on the first frame |
| `id` | `int` | Required | Folder ID |
| `title` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Folder name (max 12 UTF-8 chars) |
| `emoticon` | `string` | Optional `flags.25` | Emoji to use as icon for the folder |
| `color` | `int` | Optional `flags.27` | A color ID for the folder tag associated to this folder, see here for more info |
| `pinned_peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | Pinned chats, folders can have unlimited pinned chats |
| `include_peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | Include the following chats in this folder |
| `exclude_peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | Exclude the following chats from this folder |

## Type

[`DialogFilter`](../../type/DialogFilter/README.md)

Other constructors of this type : [`dialogFilterDefault`](../../constructor/dialogFilterDefault/README.md) , [`dialogFilterChatlist`](../../constructor/dialogFilterChatlist/README.md)

## Related

[`dialogFilterChatlist`](../../constructor/dialogFilterChatlist/README.md) , [`dialogFilterDefault`](../../constructor/dialogFilterDefault/README.md) , [`dialogFilterSuggested`](../../constructor/dialogFilterSuggested/README.md) , [`updateDialogFilter`](../../constructor/updateDialogFilter/README.md) , [`updateDialogFilters`](../../constructor/updateDialogFilters/README.md) , [`inputChatlistDialogFilter`](../../constructor/inputChatlistDialogFilter/README.md) , [`updateDialogFilterOrder`](../../constructor/updateDialogFilterOrder/README.md) , [`dialog`](../../constructor/dialog/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Changed
* [Layer 111](../../layer/111/README.md) : Added
