"use client"
// MUI Imports
import Typography from '@mui/material/Typography'
import Button from '@mui/material/Button'

// Third-party Imports
import classnames from 'classnames'
import Grid from '@mui/material/Grid2'
// Styles Imports
import frontCommonStyles from '@views/front-pages/styles.module.css'
import KnowledgeBase from '@/views/front-pages/help-center/KnowledgeBase'
import { Card, CardActions, CardContent, CardHeader, Checkbox, Collapse, Divider, FormControlLabel, Grid2, IconButton } from '@mui/material'
import CardNaskah from './CardNaskah'
import kategories from "./kategories.json"
import { Component, Fragment, useState } from 'react'
// Style Imports
import tableStyles from '@core/styles/table.module.css'

export default function ({ setSelectedKategories, defaultSelected }) {
    return <Card>
        <CardHeader title="Pencarian"></CardHeader>
        <CardContent>
            <table className={tableStyles.table}>
                <tbody>
                    {kategories.map(function (kategori, index) {
                        return <Fragment key={index}><tr className='border-bs-0'>
                            <th className='pis-0 text-left bg-actionHover'>
                                <Typography color='text.primary' className='font-medium whitespace-nowrap flex-grow min-is-[225px]'>
                                    {kategori?.name}
                                </Typography>
                            </th></tr>

                            {
                                kategori?.children && kategori?.children.map(function (item, key) {
                                    return <tr key={key} className='border-be'>
                                        <td className='pis-0 ' >
                                            <FormControlLabel
                                                label={item?.name} control={
                                                    <Checkbox
                                                        onChange={(e) => {
                                                            if (e.target.checked) {
                                                                setSelectedKategories(prev => [...prev, item])
                                                            }
                                                            else {
                                                                setSelectedKategories(prev =>
                                                                    prev.filter(x => x !== item)
                                                                )
                                                            }

                                                        }}
                                                    />} />

                                        </td></tr>
                                })
                            }</Fragment>
                    })}
                </tbody></table>
        </CardContent>
    </Card>
}