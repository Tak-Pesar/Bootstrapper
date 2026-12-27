[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / dialogFilterChatlist

# dialogFilterChatlist

A folder imported using a chat folder deep link

```tl
dialogFilterChatlist#96537bd7 flags:# has_my_invites:flags.26?true title_noanimate:flags.28?true id:int title:TextWithEntities emoticon:flags.25?string color:flags.27?int pinned_peers:Vector<InputPeer> include_peers:Vector<InputPeer> = DialogFilter;
```

* ID : `#96537bd7`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/dialogFilterChatlist/](https://tl.liveproto.dev/constructor/dialogFilterChatlist/)
* Telegram docs : [core.telegram.org/constructor/dialogFilterChatlist](https://core.telegram.org/constructor/dialogFilterChatlist)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `has_my_invites` | `true` | Flag `flags.26` | Whether the current user has created some chat folder deep links to share the folder as well |
| `title_noanimate` | `true` | Flag `flags.28` | If set, any animated emojis present in title should not be animated and should be instead frozen on the first frame |
| `id` | `int` | Required | ID of the folder |
| `title` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Name of the folder (max 12 UTF-8 chars) |
| `emoticon` | `string` | Optional `flags.25` | Emoji to use as icon for the folder |
| `color` | `int` | Optional `flags.27` | A color ID for the folder tag associated to this folder, see here for more info |
| `pinned_peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | Pinned chats, folders can have unlimited pinned chats |
| `include_peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | Chats to include in the folder |

## Type

[`DialogFilter`](../../type/DialogFilter/README.md)

Other constructors of this type : [`dialogFilter`](../../constructor/dialogFilter/README.md) , [`dialogFilterDefault`](../../constructor/dialogFilterDefault/README.md)

## Related

[`inputChatlistDialogFilter`](../../constructor/inputChatlistDialogFilter/README.md) , [`dialogFilter`](../../constructor/dialogFilter/README.md) , [`dialogFilterDefault`](../../constructor/dialogFilterDefault/README.md) , [`dialogFilterSuggested`](../../constructor/dialogFilterSuggested/README.md) , [`updateDialogFilter`](../../constructor/updateDialogFilter/README.md) , [`updateDialogFilters`](../../constructor/updateDialogFilters/README.md) , [`updateDialogFilterOrder`](../../constructor/updateDialogFilterOrder/README.md) , [`dialog`](../../constructor/dialog/README.md)

## Layer history

* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 176](../../layer/176/README.md) : Changed
* [Layer 158](../../layer/158/README.md) : Added
