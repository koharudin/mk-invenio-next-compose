'use client'

import { Box, TextField, Typography, InputAdornment } from '@mui/material'
import { IconSearch } from '@tabler/icons-react'
import { useState } from 'react'

export default function SearchControl({handleSearch}) {

  const [keyword, setKeyword] = useState('')
  return (
    <Box
      sx={{
        width: '100%',
        display: 'flex',
        justifyContent: 'center',
        alignItems: 'center',
        flexDirection: 'column',
        px: 2,
        backgroundColor: 'background.default'
      }}
    >
      
      <TextField
        fullWidth
        onChange={e => setKeyword(e.target.value)}
        onKeyDown={e => {
          if (e.key === 'Enter') {
            handleSearch(keyword)
          }
        }}
        placeholder='Search anything...'
        variant='outlined'
        sx={{
            width: '100%',
            maxWidth: 700,

          '& .MuiOutlinedInput-root': {
            borderRadius: '999px',
            fontSize: '1.1rem',
            backgroundColor: 'background.paper',
            transition: 'all .2s ease',

            '& fieldset': {
              borderColor: 'divider'
            },

            '&:hover': {
              boxShadow: '0 2px 10px rgba(0,0,0,0.08)'
            },

            '&.Mui-focused': {
              boxShadow: '0 2px 14px rgba(0,0,0,0.12)'
            }
          },

          '& .MuiInputBase-input': {
            py: 3
          }
        }}
        InputProps={{
          startAdornment: (
            <InputAdornment position='start'>
              <IconSearch size={22} stroke={1.8} />
            </InputAdornment>
          )
        }}
      />
    </Box>
  )
}